<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Style\Table;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpWord\Style\Image;
use PhpOffice\PhpWord\SimpleType\Jc;

use Illuminate\Validation\Rule;

use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Diploma;
use App\Models\DiplomaCurriculum;
use App\Models\CurriculumSubjects;
use App\Models\DopRequest;
use App\Models\DopRequestQuery;
use App\Models\SubjectOffering;
use App\Models\Subjects;
use App\Models\Profile;
use App\Models\Qualification;
use App\Models\WorkingSemSy;
use App\Models\Trainer;
use App\Models\Assessor;
use App\Models\Advising;
use App\Models\AdvisingEnrolledSubjects;
use App\Models\AssessorQualification;
use App\Models\QualificationCompetency;
use App\Models\TrainerQualification;
use App\Models\Enrollee;
use App\Models\Enrollee_Assessor;
use App\Models\Enrollee_Assessor_Grade;
use App\Models\Enrollee_Grade;
use App\Models\TrainerTMC;
use App\Models\TrainerNTTC;
use App\Models\RequestedDocument;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Mail\Mailer;
use App\Models\Classification;
use App\Models\Document;
use App\Rules\CheckAge;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    public function exportTrainerSubjectScheduleToWord($id)
    {
        $selectedSemSy = $this->getSemSyUserlogged2();
        if (!$selectedSemSy) {
            return redirect()->back()->with('error', 'No semester/school year selected.');
        }

        $w_semester = optional($selectedSemSy)->w_semester;
        $w_sy = optional($selectedSemSy)->w_sy;

        $trainerqualificationschedule = DB::table('advising_enrolled_subjects as a')
            ->join('advising as b', 'b.id', '=', 'a.advisingID')
            ->join('users as c', 'c.id', '=', 'b.user_id')
            ->join('curriculum_subject_offering as d', 'd.id', '=', 'a.subjectOfferingID')
            ->where('a.subjectOfferingID', $id)
            ->where('a.status', 1)
            ->where('b.adv_sy', $w_sy)
            ->where('b.adv_semester', $w_semester)
            ->select(
                'a.id as aesID',
                'a.*',
                'b.*',
                'd.*',
                DB::raw("CONCAT(c.lname, ', ', c.fname, ' ', c.mname) as fullname")
            )
            ->get();

        $subjectID = optional($trainerqualificationschedule->first())->subjectID;


         $quer2 = DB::table('subjects as a')
            ->where('a.id', $subjectID)
            ->first();

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        $centerStyle = ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER];

        $section->addText("Report of Grades", ['bold' => true, 'size' => 16], $centerStyle);
        $section->addText($quer2->subj_code.' - '.$quer2->subj_description, ['bold' => true, 'size' => 16], $centerStyle);

        // Table header
        $table = $section->addTable(['borderSize' => 6, 'borderColor' => '000000']);
        $table->addRow();
        $centerTextStyle = ['alignment' => Jc::CENTER];
        $table->addCell(700)->addText("#", [], $centerTextStyle);
        $table->addCell(4500)->addText("Name");
        $table->addCell(1500)->addText("Year Level", [], $centerTextStyle);
        $table->addCell(1000)->addText("Section", [], $centerTextStyle);
        $table->addCell(1000)->addText("Grade", [], $centerTextStyle);

        // Table data
        $count=1;
        foreach ($trainerqualificationschedule as $row) {
            $table->addRow();
            $table->addCell(700)->addText($count, [], $centerTextStyle);
            $table->addCell(4500)->addText($row->fullname);
            $table->addCell(1500)->addText($row->adv_year_level, [], $centerTextStyle);
            $table->addCell(1000)->addText($row->section, [], $centerTextStyle);
            $table->addCell(1000)->addText($row->grade, [], $centerTextStyle);
            $count++;
        }

        $filename = $quer2->subj_code.' - '.$quer2->subj_description.'.docx';
        $tempFile = storage_path($filename);
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempFile);

        return response()->download($tempFile)->deleteFileAfterSend(true);
    }

    public function exportQualificationGrades(Request $request, $id)
    {
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        $section->addText("Report of Qualification Grades", ['bold' => true, 'size' => 16], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);

        // Fetch enrollees and their average grade
        $rows = DB::table('qualification_enrollee as a')
            ->join('users as u', 'u.id', '=', 'a.user_id')
            ->leftJoin('enrollee_grade as eg', 'eg.qual_enrollee_id', '=', 'a.id')
            ->where('a.trainer_qualID', $id)
            ->select('u.lname', 'u.fname', 'u.mname', 'a.id as enrollee_id', DB::raw('IFNULL(AVG(eg.grades), "") as average'))
            ->groupBy('a.id', 'u.lname', 'u.fname', 'u.mname')
            ->orderBy('u.lname', 'asc')
            ->get();

        // Table header
        $table = $section->addTable(['borderSize' => 6, 'borderColor' => '000000']);
        $table->addRow();
        $centerTextStyle = ['alignment' => Jc::CENTER];
        $table->addCell(700)->addText("#", [], $centerTextStyle);
        $table->addCell(4500)->addText("Name");
        $table->addCell(2000)->addText("Remarks", [], $centerTextStyle);

        $count = 1;
        foreach ($rows as $r) {
            $table->addRow();
            $table->addCell(700)->addText($count, [], $centerTextStyle);
            $fullname = $r->lname . ', ' . $r->fname . ' ' . ($r->mname ?? '');
            $table->addCell(4500)->addText($fullname);

            // Determine remarks based on average grade
            $remarks = '';
            if ($r->average !== '') {
                $avg = (float)$r->average;
                $remarks = ($avg >= 4 || $avg <= 0) ? 'Not Yet Competent' : 'Competent';
            }
            $table->addCell(2000)->addText($remarks, [], $centerTextStyle);
            $count++;
        }

        $fileName = 'Qualification_Grades_' . $id . '.docx';
        $tempFile = storage_path($fileName);
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempFile);

        return response()->download($tempFile)->deleteFileAfterSend(true);
    }
    public function createWordDocument(Request $request)
    {
        // Create a new Word document
        $phpWord = new PhpWord();

        // Set small margin for the section
        $section = $phpWord->addSection([
            'marginLeft' => 0, // Small left margin (in twips)
            'marginRight' => 400, // Small right margin
            'marginTop' => 0, // Small top margin
            'marginBottom' => 400 // Small bottom margin
        ]);

        // Add an image header to the document
        $header = $section->addHeader();
        $header->addImage(
            public_path('assets/js/DiplomaTORHeader2.png'), // Path to your image
            [
                'width' => 550, // Adjust width as needed
                'height' => 90, // Adjust height as needed
                'alignment' => 'center',
                'marginTop' => 0, // Remove top margin
                'marginLeft' => 0, // Remove left margin
                'marginRight' => 0, // Remove right margin
                'marginBottom' => 0 // Remove bottom margin
            ]
        );

        // Add content to the document
        $section->addText('Hello, this is a sample Word document generated in Laravel!');

        // Save the document as a temporary file
        $fileName = 'sample_document.docx';
        $tempFilePath = storage_path($fileName);
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempFilePath);

        // Return the document as a download
        return response()->download($tempFilePath)->deleteFileAfterSend(true);
    }
    public function getStudentNameInTOR($student) {
        $quer2 = DB::table('users as a')
                    ->select(DB::raw("CONCAT(a.fname, ' ', a.mname, ' ', a.lname) as full_name")) // Concatenate columns
                    ->where('a.id', $student)
                    ->first();
        return $quer2->full_name;
    }
    public function getStudentInformationInTOR($student) {
        $quer2 = DB::table('user_profile as a')
                    ->select('a.*') // Concatenate columns
                    ->where('a.user_id', $student)
                    ->first();
        return $quer2;
    }

    public function getYearLevelsDiplomaInTORJSONPerSem(Request $request) {
        $quer2 = DB::table('advising_enrolled_subjects as a')
                ->join('curriculum_subject_offering as b', 'b.id', '=', 'a.subjectOfferingID')
                ->join('subjects as c', 'c.id', '=', 'b.subjectID')
                ->where('a.advisingID', '=', $request->id)
                ->select('c.*','a.grade')
                ->get();
        return $quer2;
    }
    public function getSubjectsEnrolledByYearLevelAndSem($advisingID) {
        $quer2 = DB::table('advising_enrolled_subjects as a')
                ->join('curriculum_subject_offering as b', 'b.id', '=', 'a.subjectOfferingID')
                ->join('subjects as c', 'c.id', '=', 'b.subjectID')
                ->where('a.advisingID', '=', $advisingID)
                //->where('a.status', '=', 1)
                ->select('c.*','a.*')
                ->get();
        return $quer2;
    }
    public function exportWord_HD(Request $request, $id)
    {
        $phpWord = new PhpWord();

        // Add a section
        $section = $phpWord->addSection([
            'orientation' => 'portrait',
            'marginTop' => 0,
            'marginRight' => 0,
            'marginBottom' => 0,
            'marginLeft' => 0,
            'pageSizeW' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(8.5),
            'pageSizeH' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(13),
        ]);

         // Retrieve the necessary data from the database
         $studentNameInTOR = $this->getStudentNameInTOR($id);
         $studentInformationInTOR = $this->getStudentInformationInTOR($id);
         $selectedSemSy = $this->getSemSyUserlogged2();
         $w_semester = optional($selectedSemSy)->w_semester;
         $w_sy = optional($selectedSemSy)->w_sy;

        // Add a header and insert the image there
        $header = $section->addHeader();
        $imagePath = 'assets/js/DiplomaTORHeader2.png'; // Replace with the actual path to your image
        $imageOptions = ['width' => 590, 'height' => 90, 'alignment' => 'left'];

        // Add image to the header
        $header->addImage($imagePath, $imageOptions);

        // Set margins to zero for the section
        $section->setMargin(['top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0 ]);

        $section->addText(
            "Date: " . date('F d, Y'),
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 0.8, 'bold' => true],
            ['alignment' => 'right', 'spaceAfter' => 0, 'indentation' => ['right' => 600]]
        );
        $section->addText("");

        $section->addText(" ",['name' => 'Courier New', 'size' => 6, 'lineHeight' => 0.2]);
        // Add text to the section
        $section->addText(
            "CERTIFICATE OF HONORABLE DISMISSAL",
            ['name' => 'Courier New', 'size' => 18, 'lineHeight' => 0.8, 'color' => '0000FF', 'bold' => true],
            ['alignment' => 'center', 'spaceAfter' => 0]
        );
        $section->addText(
            "TRANSFER CREDENTIAL",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 0.8, 'italic' => true],
            ['alignment' => 'center', 'spaceAfter' => 0]
        );
        $section->addText("");

        $section->addText(
            "TO WHOM IT MAY CONCERN:",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 0.8, 'bold' => true ],
            ['alignment' => 'left', 'spaceAfter' => 0, 'indentation' => ['left' => 600]]
        );
        $section->addText("");
        $section->addText(
            "         THIS IS TO CERTIFY that Mr/Ms. ".$studentNameInTOR." who was officially enrolled in ".strtoupper($studentInformationInTOR->name)." during SY ".$studentInformationInTOR->adv_sy." of DAVAO ORIENTAL POLYTECHNIC INSTITUTE (Formerly LUPON SCHOOL OF FISHERIES) is hereby granted transfer/honorable dismissal this date.",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 1 ],
            ['alignment' => 'left', 'spaceAfter' => 0, 'indentation' => ['left' => 600, 'right' => 600]]
        );
        $section->addText("");
        $section->addText(
            "         A certified copy of his OFFICIAL TRANSCRIPT OF RECORDS will be forwarded only upon the receipt of the RETURN SLIP below.",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 1 ],
            ['alignment' => 'left', 'spaceAfter' => 0, 'indentation' => ['left' => 600, 'right' => 600]]
        );
        $section->addText("");
        $section->addText(
            "NIMFA M. LIM",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 0.8, 'bold' => true],
            ['alignment' => 'right', 'spaceAfter' => 0, 'indentation' => ['right' => 600]]
        );
        $section->addText(
            "Registrar II",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 0.8, 'bold' => true],
            ['alignment' => 'right', 'spaceAfter' => 0, 'indentation' => ['right' => 600]]
        );
        $section->addText("");
        $section->addText(
            "Not Valid",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 0.8, 'italic' => true ],
            ['alignment' => 'left', 'spaceAfter' => 0, 'indentation' => ['left' => 600, 'right' => 600]]
        );
        $section->addText(
            "Without",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 0.8, 'italic' => true  ],
            ['alignment' => 'left', 'spaceAfter' => 0, 'indentation' => ['left' => 600, 'right' => 600]]
        );
        $section->addText(
            "School Seal/",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 0.8, 'italic' => true  ],
            ['alignment' => 'left', 'spaceAfter' => 0, 'indentation' => ['left' => 600, 'right' => 600]]
        );
        $section->addText("");
        $section->addText(
            "============================================================================",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 0.8 ],
            ['alignment' => 'left', 'spaceAfter' => 0, 'indentation' => ['left' => 600, 'right' => 600]]
        );
        $section->addText(
            "TRANSCRIPT REQUEST",
            ['name' => 'Courier New', 'size' => 18, 'lineHeight' => 0.8, 'color' => '0000FF', 'bold' => true],
            ['alignment' => 'center', 'spaceAfter' => 0]
        );
        $section->addText("");
        $section->addText(
            "Date: " . date('F d, Y'),
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 0.8, 'bold' => true],
            ['alignment' => 'right', 'spaceAfter' => 0, 'indentation' => ['right' => 600]]
        );
        $section->addText("");
        $section->addText(
            "The Registrar",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 0.8, 'bold' => true ],
            ['alignment' => 'left', 'spaceAfter' => 0, 'indentation' => ['left' => 600, 'right' => 600]]
        );
        $section->addText(
            "DAVAO ORIENTAL POLYTECHNIC INSTITUTE",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 0.8 ],
            ['alignment' => 'left', 'spaceAfter' => 0, 'indentation' => ['left' => 600, 'right' => 600]]
        );
        $section->addText(
            "Lupon, Davao Oriental",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 0.8 ],
            ['alignment' => 'left', 'spaceAfter' => 0, 'indentation' => ['left' => 600, 'right' => 600]]
        );
        $section->addText("");
        $section->addText(
            "Sir/Madam:",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 0.8, 'bold' => true ],
            ['alignment' => 'left', 'spaceAfter' => 0, 'indentation' => ['left' => 600, 'right' => 600]]
        );
        $section->addText("");
        $section->addText(
            "      Please furnish us a copy of the Official Transcript of Records of Mr/Ms. ".$studentNameInTOR." who was a _______________________ student in the Department of __________________________ in your school during the school year ".$studentInformationInTOR->adv_sy.".",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 1 ],
            ['alignment' => 'left', 'spaceAfter' => 0, 'indentation' => ['left' => 600, 'right' => 600]]
        );
        $section->addText("");
        $section->addText(
            "      He is temporarily enrolled in ".strtoupper($studentInformationInTOR->name)." upon presenting his Honorable Dismissal granted by your school.",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 1 ],
            ['alignment' => 'left', 'spaceAfter' => 0, 'indentation' => ['left' => 600, 'right' => 600]]
        );
        $section->addText("");
        $section->addText(
            "      A certified copy of his OFFICIAL TRANSCRIPT OF RECORDS will be forwarded only upon the receipt of the RETURN SLIP below.",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 1 ],
            ['alignment' => 'left', 'spaceAfter' => 0, 'indentation' => ['left' => 600, 'right' => 600]]
        );
        $section->addText("");
        $section->addText(
            "NIMFA M. LIM",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 0.8, 'bold' => true],
            ['alignment' => 'right', 'spaceAfter' => 0, 'indentation' => ['right' => 1200]]
        );
        $section->addText(
            "Registering Officer",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 0.8, 'bold' => true],
            ['alignment' => 'right', 'spaceAfter' => 0, 'indentation' => ['right' => 600]]
        );
        $section->addText("");
        $section->addText(
            "________________________",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 0.8],
            ['alignment' => 'right', 'spaceAfter' => 0, 'indentation' => ['right' => 600]]
        );
        $section->addText(
            "________________________",
            ['name' => 'Courier New', 'size' => 12, 'lineHeight' => 0.8],
            ['alignment' => 'right', 'spaceAfter' => 0, 'indentation' => ['right' => 600]]
        );


        // Add table with 4 columns and 10 rows
        $table = $section->addTable(['borderSize' => 6, 'borderColor' => '000000', 'alignment' => 'center']);
        $table->setWidth(3000);

        $row = $table->addRow();

        $cell = $row->addCell()->addText('#', null, ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $cell = $row->addCell()->addText('ULI ', null, ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $cell = $row->addCell()->addText('Name ', null, ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $cell = $row->addCell()->addText('Grade ', null, ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);


        // Add a footer with the page counter
        $footer = $section->addFooter();
        $footerTextRun = $footer->addTextRun(['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]); // Center align the footer text
        $footerTextRun->addField('PAGE'); // Current page number
        $footerTextRun->addText(' of ');  // Separator text
        $footerTextRun->addField('NUMPAGES'); // Total number of pages

        // Save the document
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save(storage_path('app/public/HD_'.$studentNameInTOR.'.docx'));

        // Download the document
        return response()->download(storage_path('app/public/HD_'.$studentNameInTOR.'.docx'))->deleteFileAfterSend(true);
    }

    public function exportWord_2(Request $request, $id)
    {
        $phpWord = new PhpWord();

        // Add a section
        $section = $phpWord->addSection([
            'orientation' => 'portrait',
            'marginTop' => 0,
            'marginRight' => 0,
            'marginBottom' => 0,
            'marginLeft' => 0,
            'pageSizeW' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(8.5),
            'pageSizeH' => \PhpOffice\PhpWord\Shared\Converter::inchToTwip(13),
        ]);

        // Add a header and insert the image there
        $header = $section->addHeader();
        $imagePath = 'assets/js/DiplomaTORHeader2.png'; // Replace with the actual path to your image
        $imageOptions = ['width' => 590, 'height' => 90, 'alignment' => 'left'];

        // Add image to the header
        $header->addImage($imagePath, $imageOptions);

        // Set margins to zero for the section
        $section->setMargin(['top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0 ]);

        $section->addText(" ",['name' => 'Courier New', 'size' => 6, 'lineHeight' => 0.2]);
        // Add text to the section
        $section->addText(
            "OFFICIAL TRANSCRIPT OF RECORDS",
            ['name' => 'Courier New', 'size' => 18, 'lineHeight' => 0.8, 'color' => '0000FF', 'bold' => true],
            ['alignment' => 'center', 'spaceAfter' => 0]
        );
        $section->addText("");

        $selectedSemSy = $this->getSemSyUserlogged2();
        $w_semester = optional($selectedSemSy)->w_semester;
        $w_sy = optional($selectedSemSy)->w_sy;
        // Retrieve the necessary data from the database
        $studentNameInTOR = $this->getStudentNameInTOR($id);
        $studentInformationInTOR = $this->getStudentInformationInTOR($id);
        $studentDiplomaInTOR = $this->getStudentDiplomaInTOR($id, $w_sy, $w_semester);


        $trainerqualificationschedule = DB::table('advising_enrolled_subjects as a')
            ->join('advising as b', 'b.id', '=', 'a.advisingID')
            ->join('users as c', 'c.id', '=', 'b.user_id')
            ->join('curriculum_subject_offering as d', 'd.id', '=', 'a.subjectOfferingID')
            ->where('a.subjectOfferingID', $id)
            ->where('b.adv_sy',$w_sy)
            ->where('b.adv_semester',$w_semester)
            ->select(
                'a.id as aesID',
                'a.*',
                'b.*',
                'd.*',
                DB::raw("CONCAT(c.lname, ', ', c.fname, ' ', c.mname) as fullname")
            )
            //->orderBy('c.lname', 'ASC')
            ->get();

        //Table for Information
        $table1 = $section->addTable(
            ['borderSize' => 0, 'borderColor' => 'ffffff', 'alignment' => 'left']
        );
        $table1->setWidth(4200);

        $style = ['indentation' => ['left' => 200]];
        $section->addText('', null, $style);

        $row = $table1->addRow();
        $row->addCell(330)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(2000)->addText("Name", ['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(2000)->addText(": ".$studentNameInTOR ,  ['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);

        $row = $table1->addRow();
        $row->addCell(330)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText("Address", ['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell(2100)->addText(": ".$studentInformationInTOR->full_address, ['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);

        $row = $table1->addRow();
        $row->addCell(330)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText("Date of Birth",['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText(": ".$studentInformationInTOR->birthdate, ['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);

        $row = $table1->addRow();
        $row->addCell(330)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText("Place of Birth", ['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText(": ".$studentInformationInTOR->full_address, ['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);

        $row = $table1->addRow();
        $row->addCell(330)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText("Elementary",['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText(": ".$studentInformationInTOR->elementary, ['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);

        $row = $table1->addRow();
        $row->addCell(330)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText("Year Graduated",['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText(": ".$studentInformationInTOR->elem_year_graduated, ['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);

        $row = $table1->addRow();
        $row->addCell(330)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText("High School",['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText(": ".$studentInformationInTOR->highschool, ['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);

        $row = $table1->addRow();
        $row->addCell(330)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText("Year Graduated",['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText(": ".$studentInformationInTOR->high_year_graduated, ['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);

        $row = $table1->addRow();
        $row->addCell(330)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText("Course",['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText(": ".$studentDiplomaInTOR->name, ['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);

        $row = $table1->addRow();
        $row->addCell(330)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText("DATE GRADUATED/",['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText(": 2012", ['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);

        $row = $table1->addRow();
        $row->addCell(330)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText("Last Attended", ['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $row->addCell()->addText("", ['name' => 'Courier New', 'size' => 10], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);


        // Ensure the ULI text is added directly after the table without extra space.
        $section->addText(
            "ULI: ".substr($studentInformationInTOR->uli, 0, 15),
            ['name' => 'Courier New', 'size' => 10, 'lineHeight' => 0.8, 'bold' => true],
            ['alignment' => 'right', 'spaceAfter' => 0, 'indentation' => ['right' => 400]]
        );


        $section->addText("");

        //table for grades
        $table2 = $section->addTable(
            ['borderSize' => 0, 'borderColor' => 'black', 'alignment' => 'left']
        );
        $table2->setWidth(11500);

        $style2 = ['indentation' => ['left' => 200]];
        $section->addText('', null, $style2);

        $row2 = $table2->addRow();
        $row2->addCell(370,
            [
                'borderTopColor' => 'FFFFFF',
                'borderLeftColor' => 'FFFFFF',
                'borderBottomColor' => 'FFFFFF',
                'borderTopSize' => 0,
                'borderLeftSize' => 0,
                'borderBottomSize' => 0
            ]
        )->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);

        $row2->addCell(1350)->addText("Course No.", ['name' => 'Courier New', 'size' => 11], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row2->addCell(5690)->addText("Descriptive Title", ['name' => 'Courier New', 'size' => 11], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row2->addCell(1200)->addText("Final Grade", ['name' => 'Courier New', 'size' => 11], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row2->addCell(900)->addText("Credit Units", ['name' => 'Courier New', 'size' => 11], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row2->addCell(2300)->addText("Remarks", ['name' => 'Courier New', 'size' => 11], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);

        $result = $this->getYearLevelsDiplomaInTOR($id);

        $result = $result->sortBy(function ($item) {
            $year = (int) filter_var($item->adv_year_level, FILTER_SANITIZE_NUMBER_INT);
            $semester = $item->adv_semester === '1st' ? 1 : 2;
            $acadYear = $item->adv_sy;

            // Combine into a sortable string (e.g., "2023-2024_1_1")
            return sprintf('%s_%d_%d', $acadYear, $year, $semester);
        });

        // Convert back to an array if needed for further use
        $result = $result->values(); // Retain reindexed keys

        foreach ($result as $item){

                //semester label
                $row2 = $table2->addRow();
                $row2->addCell(370, ['borderTopColor' => 'FFFFFF', 'borderLeftColor' => 'FFFFFF', 'borderBottomColor' => 'FFFFFF', 'borderTopSize' => 0, 'borderLeftSize' => 0, 'borderBottomSize' => 0 ])->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
                $cell = $row2->addCell(11300, ['bgColor' => '00008B']);
                $cell->getStyle()->setGridSpan(5);
                $cell->addText($item->adv_year_level." (".$item->adv_semester.") ".$item->adv_sy, ['name' => 'Courier New', 'size' => 11, 'bold' => true], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0]);

                $result2 = $this->getSubjectsEnrolledByYearLevelAndSem($item->id);
                foreach ($result2 as $item2) {
                    $row2 = $table2->addRow();
                    $cellStyle = [
                        'borderTopSize' => 0,
                        'borderLeftSize' => 0,
                        'borderBottomSize' => 0,
                        'borderRightSize' => 0,
                        'borderTopColor' => 'FFFFFF',
                        'borderLeftColor' => 'FFFFFF',
                        'borderBottomColor' => 'FFFFFF',
                        'borderRightColor' => 'FFFFFF'
                    ];

                    // Convert numeric grade to grade point and indication
                    $numericGrade = floatval($item2->grade); // assuming grade is numeric
                    $gradePoint = 0;
                    $indication = "";

                    if ($numericGrade == 1000) {
                        $gradePoint = "INC";
                        $indication = "Incomplete";

                    } elseif ($numericGrade >= 95 && $numericGrade <= 100) {
                        $gradePoint = 1.0;
                        $indication = "Excellent";

                    } elseif ($numericGrade == 94) {
                        $gradePoint = 1.1;
                        $indication = "Very Good";

                    } elseif ($numericGrade == 93) {
                        $gradePoint = 1.2;
                        $indication = "Very Good";

                    } elseif ($numericGrade == 92) {
                        $gradePoint = 1.3;
                        $indication = "Very Good";

                    } elseif ($numericGrade == 91) {
                        $gradePoint = 1.4;
                        $indication = "Very Good";

                    } elseif ($numericGrade == 90) {
                        $gradePoint = 1.5;
                        $indication = "Very Good";

                    } elseif ($numericGrade == 89) {
                        $gradePoint = 1.6;
                        $indication = "Good";

                    } elseif ($numericGrade == 88) {
                        $gradePoint = 1.7;
                        $indication = "Good";

                    } elseif ($numericGrade == 87) {
                        $gradePoint = 1.8;
                        $indication = "Good";

                    } elseif ($numericGrade == 86) {
                        $gradePoint = 1.9;
                        $indication = "Good";

                    } elseif ($numericGrade == 85) {
                        $gradePoint = 2.0;
                        $indication = "Good";

                    } elseif ($numericGrade == 84) {
                        $gradePoint = 2.1;
                        $indication = "Fair";

                    } elseif ($numericGrade == 83) {
                        $gradePoint = 2.2;
                        $indication = "Fair";

                    } elseif ($numericGrade == 82) {
                        $gradePoint = 2.3;
                        $indication = "Fair";

                    } elseif ($numericGrade == 81) {
                        $gradePoint = 2.4;
                        $indication = "Fair";

                    } elseif ($numericGrade == 80) {
                        $gradePoint = 2.5;
                        $indication = "Fair";

                    } elseif ($numericGrade == 79) {
                        $gradePoint = 2.6;
                        $indication = "Passed";

                    } elseif ($numericGrade == 78) {
                        $gradePoint = 2.7;
                        $indication = "Passed";

                    } elseif ($numericGrade == 77) {
                        $gradePoint = 2.8;
                        $indication = "Passed";

                    } elseif ($numericGrade == 76) {
                        $gradePoint = 2.9;
                        $indication = "Passed";

                    } elseif ($numericGrade == 75) {
                        $gradePoint = 3.0;
                        $indication = "Passed";

                    } elseif ($numericGrade < 75 && $numericGrade != 0) {
                        $gradePoint = 5.0;
                        $indication = "Failed";

                    } elseif ($numericGrade == 0) {
                        $gradePoint = "-";
                        $indication = "No Grade";
                    }


                    $row2->addCell(370, $cellStyle)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
                    $row2->addCell(1350, $cellStyle)->addText($item2->subj_code, ['name' => 'Courier New', 'size' => 11], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
                    $row2->addCell(5690, $cellStyle)->addText($item2->subj_description, ['name' => 'Courier New', 'size' => 11], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
                    $row2->addCell(1200, $cellStyle)->addText($gradePoint, ['name' => 'Courier New', 'size' => 11], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
                    $row2->addCell(900, $cellStyle)->addText($item2->units, ['name' => 'Courier New', 'size' => 11], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
                    $row2->addCell(2300, $cellStyle)->addText($indication, ['name' => 'Courier New', 'size' => 11], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
                }
        }

        $row2 = $table2->addRow();
        $row2->addCell(370,$cellStyle, ['borderTopColor' => 'FFFFFF', 'borderLeftColor' => 'FFFFFF', 'borderBottomColor' => 'FFFFFF', 'borderTopSize' => 0, 'borderLeftSize' => 0, 'borderBottomSize' => 0 ])->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $cell = $row2->addCell(11300,$cellStyle, ['bgColor' => 'FFFFFF']);
        $cell->getStyle()->setGridSpan(5);
        $cell->addText(" ", ['name' => 'Courier New', 'size' => 11, 'bold' => true], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0]);

        $row2 = $table2->addRow();
        $row2->addCell(370,$cellStyle, ['borderTopColor' => 'FFFFFF', 'borderLeftColor' => 'FFFFFF', 'borderBottomColor' => 'FFFFFF', 'borderTopSize' => 0, 'borderLeftSize' => 0, 'borderBottomSize' => 0 ])->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $cell = $row2->addCell(11300, $cellStyle, ['bgColor' => 'FFFFFF']);
        $cell->getStyle()->setGridSpan(5);
        $cell->addText("************************* Transcript Closed *************************", ['name' => 'Courier New', 'size' => 11, 'bold' => false], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0]);

        $row2 = $table2->addRow();
        $row2->addCell(370,$cellStyle, ['borderTopColor' => 'FFFFFF', 'borderLeftColor' => 'FFFFFF', 'borderBottomColor' => 'FFFFFF', 'borderTopSize' => 0, 'borderLeftSize' => 0, 'borderBottomSize' => 0 ])->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true ]);
        $cell = $row2->addCell(11300, $cellStyle, ['bgColor' => 'FFFFFF']);
        $cell->getStyle()->setGridSpan(5);
        $cell->addText("Anything below this line is INVALID", ['name' => 'Courier New', 'size' => 11, 'bold' => false], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0]);

        $section->addText("");
        $section->addText("Grading System:",['name' => 'Courier New', 'size' => 11, 'bold' => false], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0,  'indentation' => ['left' => 1500]]);
        $section->addText("");

        //Grading System
        $table1 = $section->addTable(
            ['borderSize' => 0, 'borderColor' => 'ffffff', 'alignment' => 'left']
        );
        $table1->setWidth(6030);

        $style = ['indentation' => ['left' => 200]];
        $section->addText('', null, $style);

        $row = $table1->addRow();
        $row->addCell(530)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(1500)->addText("GRADE", ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(2000)->addText("EQUIVALENT" ,  ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(2000)->addText("INDICATION" ,  ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);

        $row = $table1->addRow();
        $row->addCell(530)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(1500)->addText("1.0", ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(2000)->addText("100-95" ,  ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(2000)->addText("Excellent" ,  ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);

        $row = $table1->addRow();
        $row->addCell(530)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(1500)->addText("1.1-1.5", ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(2000)->addText("94-90" ,  ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(2000)->addText("Very Good" ,  ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);

        $row = $table1->addRow();
        $row->addCell(530)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(1500)->addText("1.6-2.0", ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(2000)->addText("89-85" ,  ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(2000)->addText("Good" ,  ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);

        $row = $table1->addRow();
        $row->addCell(530)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(1500)->addText("2.1-2.5", ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(2000)->addText("84-80" ,  ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(2000)->addText("Fair" ,  ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);

        $row = $table1->addRow();
        $row->addCell(530)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(1500)->addText("2.6-3.0", ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(2000)->addText("79-75" ,  ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(2000)->addText("Passed" ,  ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);

        $row = $table1->addRow();
        $row->addCell(530)->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(1500)->addText("5.0", ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(2000)->addText("Below 75" ,  ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);
        $row->addCell(2000)->addText("Failed" ,  ['name' => 'Courier New', 'size' => 10], ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);


        //table for purpose
        $table3 = $section->addTable(
            ['borderSize' => 0, 'borderColor' => 'black', 'alignment' => 'left']
        );
        $table3->setWidth(11500);

        $style3 = ['indentation' => ['left' => 200]];
        $section->addText('', null, $style2);

        $row3 = $table3->addRow();
        $row3->addCell(370, $cellStyle, [
            'borderTopColor' => 'FFFFFF',
            'borderLeftColor' => 'FFFFFF',
            'borderBottomColor' => 'FFFFFF',
            'borderTopSize' => 0,
            'borderLeftSize' => 0,
            'borderBottomSize' => 0
        ])->addText(' ', null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0, 'bold' => true]);

        $cell3 = $row3->addCell(11300, [
            'bgColor' => 'FFFFFF',
            'borderTopColor' => '000000',
            'borderTopSize' => 12, // Adjust size for the top border
            'borderBottomColor' => '000000',
            'borderBottomSize' => 12, // Adjust size for the bottom border
            'borderLeftColor' => 'FFFFFF',
            'borderLeftSize' => 0, // Remove left border
            'borderRightColor' => 'FFFFFF',
            'borderRightSize' => 0 // Remove right border
        ]);
        $cell3->getStyle()->setGridSpan(5);

        $cell3->addText(
            "Official Transcript of Records Good for DORSU, Mati City",
            ['name' => 'Courier New', 'size' => 11, 'bold' => true],
            ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0]
        );

        $section->addText("Prepared by:",['name' => 'Courier New', 'size' => 11, 'bold' => false], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0,  'indentation' => ['left' => 700]]);
        $section->addText();
        $section->addText(" ",['name' => 'Courier New', 'size' => 11, 'bold' => false], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0,  'indentation' => ['left' => 1000]]);
        $section->addText("AILYN A. ALINSUB",['name' => 'Courier New', 'size' => 11, 'bold' => false], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0,  'indentation' => ['left' => 1000]]);
        $section->addText("School Registrar",['name' => 'Courier New', 'size' => 11, 'bold' => false], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0,  'indentation' => ['left' => 1000]]);

        $section->addText(
            "Not Valid",
            ['name' => 'Courier New', 'size' => 10, 'lineHeight' => 0.8, 'bold' => true],
            ['alignment' => 'right', 'spaceAfter' => 0, 'indentation' => ['right' => 2050]]
        );
        $section->addText(
            "without School Seal",
            ['name' => 'Courier New', 'size' => 10, 'lineHeight' => 0.8, 'bold' => true],
            ['alignment' => 'right', 'spaceAfter' => 0, 'indentation' => ['right' => 1400]]
        );

        $section->addText("Certified Correct:",['name' => 'Courier New', 'size' => 11, 'bold' => false], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0,  'indentation' => ['left' => 700]]);
        $section->addText();
        $section->addText(" ",['name' => 'Courier New', 'size' => 11, 'bold' => false], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0,  'indentation' => ['left' => 1000]]);
        $section->addText("MARIA MAGDALENA P. POMAR, LPT, MVE",['name' => 'Courier New', 'size' => 11, 'bold' => false], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0,  'indentation' => ['left' => 1000]]);
        $section->addText("Vocational School Administrator III",['name' => 'Courier New', 'size' => 11, 'bold' => false], ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0,  'indentation' => ['left' => 1000]]);

        // Add a footer with the page counter
        $footer = $section->addFooter();
        $footerTextRun = $footer->addTextRun(['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]); // Center align the footer text
        $footerTextRun->addField('PAGE'); // Current page number
        $footerTextRun->addText(' of ');  // Separator text
        $footerTextRun->addField('NUMPAGES'); // Total number of pages

        // Save the document
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save(storage_path('app/public/TOR_'.$studentNameInTOR.'.docx'));

        // Download the document
        return response()->download(storage_path('app/public/TOR_'.$studentNameInTOR.'.docx'))->deleteFileAfterSend(true);

    }

    public function exportWord(Request $request, $id, $assessor)
    {
        $phpWord = new PhpWord();

        // Add a section with landscape orientation
        $section = $phpWord->addSection([
            'orientation' => 'landscape',
            'marginTop' => 0,
            'marginRight' => 0,
            'marginBottom' => 0,
            'marginLeft' => 0,
        ]);

        // Set margin to zero for the entire page
        $section->setMargin(['top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0]);

        // Add image at the top of the section
        $imagePath = 'assets/js/HeaderROG2.png'; // Replace with the actual path to your image
        $imageOptions = ['width' => 845, 'height' => 160, 'alignment' => 'center'];

        // Add image to the section
        $section->addImage(
            $imagePath,
            $imageOptions
        );

        //$this->show_assess_name($assessor)
        $section->addText(
            strtoupper("COMPOSITE GRADES IN " . $this->show_qualification_description($id) . " " . $this->show_qualification_ncType($id) . " CY " . $this->show_tainer_qualification_sy($id)),
            ['size' => 12, 'lineHeight' => 0.8],
            ['alignment' => 'center','spaceAfter' => 0]
        );

        $dateFromString = $this->show_tainer_qualification_duration_From($id);
        $dateToString = $this->show_tainer_qualification_duration_To($id);

        $formattedFromDate = Carbon::parse($dateFromString)->format('F j, Y');
        $formattedToDate = Carbon::parse($dateToString)->format('F j, Y');

        $hours = $this->show_tainer_qualification_duration_Hours($id);
        $section->addText("From: ".$formattedFromDate.' to '.$formattedToDate.' ('.$hours.' Hours)', ['size' => 10, 'lineHeight' => 0.8 ], ['alignment' => 'center']);

        // Create a table with 10 rows and 5 columns
        $table = $section->addTable(['borderSize' => 6, 'borderColor' => '000000', 'alignment' => 'center']);
        $table->setWidth(3000);

        //Header
        /* $table->addRow();
        $table->addCell(4000, ['gridSpan' => 1])->addText(" ", null, ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0]);
        $table->addCell(500, ['gridSpan' => 14])->addText("Subject: ", null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0]); */
        //Header

        $trainerqualificationscheduleenrollee = DB::table('qualification_enrollee')
            ->join('qualification_enrollee_assessor', 'qualification_enrollee_assessor.qual_enrollee_id', '=', 'qualification_enrollee.id')
            ->join('users', 'users.id', '=', 'qualification_enrollee.user_id')
            ->where('qualification_enrollee.trainer_qualID', $id)
            ->where('qualification_enrollee_assessor.assessor_id', $assessor)
            ->orderBy('users.lname', 'asc')
            ->select(
                'users.*',
                'qualification_enrollee_assessor.id as qualEnrollAsID',
                'qualification_enrollee.*', // Select all columns from 'trainer_qualifications' table
                'qualification_enrollee.id as enrollID', // Select the 'name' column from 'qualification' table with an alias
                DB::raw("(SELECT a.id FROM qualification_enrollee_assessor a, users b WHERE a.assessor_id = b.id and a.qual_enrollee_id = qualification_enrollee.id) as enroll_assessor_id"),
                DB::raw("(SELECT uli FROM user_profile WHERE user_id = users.id) as ULI"),
                DB::raw("(SELECT assessor_id FROM qualification_enrollee_assessor a, users b WHERE a.assessor_id = b.id and a.qual_enrollee_id = qualification_enrollee.id) as assessor_id"),
                DB::raw("(SELECT CONCAT(lname, ', ', COALESCE(fname, ''), ' ', mname) FROM qualification_enrollee_assessor a, users b WHERE a.assessor_id = b.id and a.qual_enrollee_id = qualification_enrollee.id) as assessor_name"),
                DB::raw('(SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) as average'),
                DB::raw('(SELECT AVG(a.grades) FROM qualification_enrollee_assessor_grades a, qualification_enrollee_assessor b WHERE a.qual_enrollee_assessor_id = b.id and b.qual_enrollee_id = qualification_enrollee.id) as average_ass'),
                DB::raw('(SELECT CASE WHEN MAX(a.grades >=4 OR a.grades <=0 ) THEN "Not Yet Competent" ELSE "Competent" END AS result FROM qualification_enrollee_assessor_grades a, qualification_enrollee_assessor b WHERE a.qual_enrollee_assessor_id = b.id and b.qual_enrollee_id = qualification_enrollee.id ) as remarks'),
                // if the composition of the average contains grades above or equal to 4 or less than 0
                DB::raw('(SELECT CASE WHEN MAX(a.grades >=4 OR a.grades <=0 ) THEN TRUE ELSE FALSE END AS result FROM qualification_enrollee_assessor_grades a, qualification_enrollee_assessor b WHERE a.qual_enrollee_assessor_id = b.id and b.qual_enrollee_id = qualification_enrollee.id ) as resultss'),
            )
            ->get();

            // Loop through the result set and echo the values
            $count=0;
            $competency = [];
            foreach ($trainerqualificationscheduleenrollee as $enrollee) {
                $count++;

                $enrolleegrade = DB::table('qualification_enrollee_assessor_grades as a')
                    ->join('qualification_enrollee_assessor as b', 'b.id', '=', 'a.qual_enrollee_assessor_id')
                    ->join('qualification_competencies as c', 'c.id', '=', 'a.qual_comp_id')
                    ->where('a.qual_enrollee_assessor_id', $enrollee->qualEnrollAsID) //
                    ->select(
                        'a.id as ID',
                        'a.grades',
                        'c.comp_category',
                        'c.comp_desc'
                    )
                    ->get();

                    $resultCount = $enrolleegrade->count();
                    $partition = 12000 / $resultCount;

                    if($count==1){
                        $num=1;

                        $uniqueCompetencyType = []; // Array to store unique competency types
                        $allCompetencyType = [];    // Array to store all competency types

                        foreach ($enrolleegrade as $enrolleess) {
                            $enrolleess2 = $enrolleess->comp_category;

                            // Check if the competency type is unique
                            if (!in_array($enrolleess2, $uniqueCompetencyType)) {
                                array_push($uniqueCompetencyType, $enrolleess2); // Push unique competency type
                            }
                            array_push($allCompetencyType, $enrolleess2); // Push all competency type
                        }

                        // Count instances per unique competency type
                        $counts = array_count_values($allCompetencyType);

                        //labels Competency Types
                        $table->addRow();
                        $table->addCell(3500, ['gridSpan' => 1,'borderColor' => 'fffff',])->addText("Student Name", null, ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0]);
                        // Iterate through unique competency types
                        foreach ($uniqueCompetencyType as $competencyType) {
                            // Determine the count for the current competency type
                            $count1 = $counts[$competencyType];

                            $table->addCell(300, ['gridSpan' => $count1])->addText($competencyType, null, ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0]);
                        }
                        $table->addCell(700, ['gridSpan' => 1])->addText(" Remarks ", null, ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0]);

                        //labels UC
                        $table->addRow();
                        $table->addCell(3500, ['gridSpan' => 1,'borderColor' => 'fffff',])->addText(" ", null, ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0]);

                        // Iterate through unique competency types
                        foreach ($uniqueCompetencyType as $competencyType) {
                            // Determine the count for the current competency type
                            $count2 = $counts[$competencyType];

                            // Add cells to the table with the competency type and its occurrence count
                            for ($i = 1; $i <= $count2; $i++) {
                                $table->addCell($partition)->addText('UC ' . $i, null, ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0]);
                            }
                        }
                        $table->addCell(700, ['gridSpan' => 1])->addText(" ", null, ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0]);

                    }

                //create name
                $table->addRow();
                $table->addCell(1000, ['gridSpan' => 1])->addText('  '.$count.'.  '.$enrollee->lname.', '.$enrollee->fname.' '.$enrollee->mname, null, ['alignment' => 'left', 'lineHeight' => 1, 'spaceAfter' => 0]);
                foreach ($enrolleegrade as $enrolleess) {
                    if($count==1){
                        array_push($competency,  $enrolleess->comp_category.' | '.$enrolleess->comp_desc);
                    }

                    $table->addCell($partition)->addText($enrolleess->grades, null, ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0]);
                }
                $table->addCell(700, ['gridSpan' => 1])->addText(" C ", null, ['alignment' => 'center', 'lineHeight' => 1, 'spaceAfter' => 0]);
            }

        // Save the document
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save(storage_path('app/public/data.docx'));

        // Download the document
        return response()->download(storage_path('app/public/data.docx'))->deleteFileAfterSend(true);
    }
    public function count_pending_request(){
        $pendingCount = DB::table('dop_request')
            ->where('status', 1)
            ->count();
        return $pendingCount;
    }

    public function count_pending_requested_documents(){
        $pendingCount = DB::table('requested_documents')
            ->where('status', 1)
            ->whereIn('doc_type', ['Diploma', 'TOR', 'Dismissal'])
            ->count();
        return $pendingCount;
    }
    /* public function getSemSyUserlogged(){
        $currentUser = auth()->user()->id;
        $quer2 = DB::table('working_sem_sy as a')
                    ->where('a.user_id', $currentUser)
                    ->get();
        return $quer2;
    } */
    public function show_tainer_qualification_duration_Hours($id)
    {
        $quer = DB::table('trainer_qualifications as a')
            ->join('qualification as b', 'b.id', '=', 'a.qualificationID')
            ->where('a.id', $id)
            ->select('b.actual_hours')
            ->get();
        //Select b.actual_hours from trainer_qualifications a
        // join qualification b on b.id = a.qualificationID
        //where a.id = $id
        if ($quer->isNotEmpty()) {
            return $quer->first()->actual_hours; // or $quer[0]->qual_description;
        } else {
            return null; // or handle the case where no results are found
        }
    }
    public function show_tainer_qualification_duration_From($id)
    {
        $quer = DB::table('trainer_qualifications as a')
            ->join('qualification as b', 'b.id', '=', 'a.qualificationID')
            ->where('a.id', $id)
            ->select('a.date_started', 'a.date_finished')
            ->get();

        if ($quer->isNotEmpty()) {
            return $quer->first()->date_started; // or $quer[0]->qual_description;
        } else {
            return null; // or handle the case where no results are found
        }
    }

    public function show_tainer_qualification_duration_To($id)
    {
        $quer = DB::table('trainer_qualifications as a')
            ->join('qualification as b', 'b.id', '=', 'a.qualificationID')
            ->where('a.id', $id)
            ->select('a.date_started', 'a.date_finished')
            ->get();

        if ($quer->isNotEmpty()) {
            return $quer->first()->date_finished; // or $quer[0]->qual_description;
        } else {
            return null; // or handle the case where no results are found
        }
    }

    public function show_tainer_qualification_sy($id)
    {
        $quer = DB::table('trainer_qualifications as a')
            ->join('qualification as b', 'b.id', '=', 'a.qualificationID')
            ->where('a.id', $id)
            ->select('a.sy')
            ->get();

        if ($quer->isNotEmpty()) {
            return $quer->first()->sy; // or $quer[0]->qual_description;
        } else {
            return null; // or handle the case where no results are found
        }
    }

    public function show_subject_offering_sem_sy($id)
    {
        $quer = DB::table('curriculum_subject_offering as a')
            ->where('a.id', $id)
            ->select(
                'a.sy',
                'a.semester'
                )
            ->get();

        if ($quer->isNotEmpty()) {
            return $quer->first()->semester.' semester of CY '.$quer->first()->sy; // or $quer[0]->qual_description;
        } else {
            return null; // or handle the case where no results are found
        }
    }

    public function show_subject_offering_details($id)
    {
        $quer = DB::table('curriculum_subject_offering as a')
            ->join('subjects as b', 'b.id', '=', 'a.subjectID')
            ->where('a.id','=', $id)
            ->get();

        if ($quer->isNotEmpty()) {
            return $quer->first()->subj_code.' '.$quer->first()->subj_description.' ('.$quer->first()->section.')';
        } else {
            return "Not Found! ".$id; // or handle the case where no results are found
        }
    }

    public function show_qualification_description($id)
    {
        $quer = DB::table('trainer_qualifications as a')
            ->join('qualification as b', 'b.id', '=', 'a.qualificationID')
            ->where('a.id', $id)
            ->select('b.qual_description')
            ->get();

        if ($quer->isNotEmpty()) {
            return $quer->first()->qual_description; // or $quer[0]->qual_description;
        } else {
            return null; // or handle the case where no results are found
        }
    }
    public function show_qualification_ncType($id)
    {
        $quer = DB::table('trainer_qualifications as a')
            ->join('qualification as b', 'b.id', '=', 'a.qualificationID')
            ->where('a.id', $id)
            ->select('b.nc_type')
            ->get();

        if ($quer->isNotEmpty()) {
            return $quer->first()->nc_type; // or $quer[0]->qual_description;
        } else {
            return null; // or handle the case where no results are found
        }
    }
    public function show_diploma_name($id)
    {
        $quer = DB::table('diploma')
            ->where('id', $id)
            ->select('name')
            ->get();

        if ($quer->isNotEmpty()) {
            return $quer->first()->name;
        } else {
            return null;
        }
    }
    public function show_diploma_curriculum_name($id)
    {
        $quer = DB::table('diploma_curriculum as a')
            ->join('diploma as b', 'b.id', '=', 'a.diplomaID')
            ->where('a.id', $id)
            ->select('b.name')
            ->get();

        if ($quer->isNotEmpty()) {
            return $quer->first()->name;
        } else {
            return null;
        }
    }
    public function show_diploma_pqf($id)
    {
        $quer = DB::table('diploma_curriculum')
            ->where('diplomaID', $id)
            ->select('pqf_level')
            ->get();

        if ($quer->isNotEmpty()) {
            return $quer->first()->pqf_level;
        } else {
            return null;
        }
    }
    public function view()
    {
        $users = User::whereHas('roles', function ($query) {
            $query->where('id', 4);
        })->get();
        $classifications = Classification::all();
        $documents = Document::all();
        return view('student.list', [
            'students' => $users,
            'classifications' => $classifications,
            'documents' => $documents,
            'page_title' => 'Students',
        ]);

    }
    public function view_diploma()
    {
        $diploma = DB::table('diploma')->get();

        return view('admin.diploma_list', [
            'diploma' =>  $diploma,
            'page_title' => 'Diploma'
        ]);

    }
    public function view_subject_offering($level, $id)
    {
        $selectedSemSy = $this->getSemSyUserlogged2();
        if ($selectedSemSy) {
            $w_semester = optional($selectedSemSy)->w_semester;
            $w_sy = optional($selectedSemSy)->w_sy;

            $diploma = DB::table('curriculum_subject_offering as aa')
                    ->where('aa.diplomaCurriculumID','=', $id)
                    ->where('aa.status','=', 1)
                    ->where('aa.semester','=', $w_semester)
                    ->where('aa.sy','=', $w_sy)
                    ->orderBy('aa.id', 'desc')
                    ->get();

            $sessionId = Auth::user();
            return view('admin.diploma_curriculum_subject_offering_list', [
                'diploma_name' => $this->show_diploma_curriculum_name($id),
                'diploma_id' => $id,
                'diploma' =>  $diploma,
                'pqf_level' => $level,
                'user' =>  $sessionId,
                'page_title' => 'Diploma Curriculum Subjects'
            ]);
        }

    }
    public function view_diploma_curriculum($id)
    {
        $diploma = DB::table('diploma_curriculum as a')
                ->join('diploma as b', 'b.id', '=', 'a.diplomaID')
                ->where('a.diplomaID', $id)
                ->orderBy('a.id', 'desc')
                ->get();

        return view('admin.diploma_curriculum_list', [
            'diploma_name' => $this->show_diploma_name($id),
            'diploma_id' => $id,
            'diploma' =>  $diploma,
            'page_title' => 'Diploma Curriculum'
        ]);

    }

    public function view_diploma_curriculum_subjects($level, $id)
    {
        $diploma = DB::table('curriculum_subjects as aa')
                ->where('aa.diplomaCurriculumID','=', $id)
                ->where('aa.status','=', 1)
                ->orderBy('aa.id', 'desc')
                ->get();

        $sessionId = Auth::user();
        return view('admin.diploma_curriculum_subject_list', [
            'diploma_name' => $this->show_diploma_curriculum_name($id),
            'diploma_id' => $id,
            'diploma' =>  $diploma,
            'pqf_level' => $level,
            'user' =>  $sessionId,
            'page_title' => 'Diploma Curriculum Subjects'
        ]);

    }

    public function view_subjects()
    {
        $subject = DB::table('subjects')->get();

        return view('admin.subject_list', [
            'subject' =>  $subject,
            'page_title' => 'Subject'
        ]);
    }
    public function view_qualification()
    {

        $qualifications = DB::table('qualification')->get();

        $page_title = 'Qualifications';

        return view('admin.qualification_list', [
            'qualification' =>  $qualifications,
            'page_title' =>  $page_title
        ]);
    }
    public function view_registration()
    {
        $page_title = 'Registration';

        return view('admin.registration_list', [
            'page_title' =>  $page_title
        ]);
    }
    public function view_user_request()
    {
        $page_title = 'User Request';
        $qualifications = DB::table('dop_request')->get();

        return view('admin.user_request_list', [
            'qualifications' =>  $qualifications,
            'page_title' =>  $page_title
        ]);
    }
    public function view_student_requested_docs()
    {
        $page_title = 'Student Requested Documents';
        $qualifications = DB::table('requested_documents')->get();

        return view('admin.student_requested_documents_list', [
            'qualifications' =>  $qualifications,
            'page_title' =>  $page_title
        ]);
    }
    public function datatable_student_requested_docs_list()
    {
        $qualificationcompetencies = DB::table('requested_documents as rd')
            ->join('users as u', 'u.id', '=', 'rd.user_id')
            ->select(
                'rd.*',
                DB::raw('CONCAT(u.fname, " ", u.mname, " ", u.lname) as student_name')
            )
            ->get();
        return DataTables::of($qualificationcompetencies)->make(true);
    }
    public function view_user_query_request()
    {
        $page_title = 'User Request Queries';
        $qualifications = DB::table('dop_request_query')->get();

        return view('admin.user_request_query_list', [
            'qualifications' =>  $qualifications,
            'page_title' =>  $page_title
        ]);
    }
    public function show_qualification($id)
    {
        $qualification = Qualification::find($id);
        return $qualification->qual_description;
    }
    public function view_qualification_competencies(Request $request, $id)
    {
        $qualifications = DB::table('qualification_competencies')->get();

        $page_title = $this->show_qualification($id).' Competencies';

        return view('admin.qualification_competencies_list', [
            'qualification' =>  $qualifications,
            'page_title' =>  $page_title
        ]);
    }
    public function show_trainer_name($id)
    {
        $trainer = User::find($id);
        return $trainer->fname." ".$trainer->lname;
    }
    public function show_assess_name($id)
    {
        $assessor = User::find($id);
        return $assessor->fname." ".$assessor->lname;
    }
    public function show_subject_code_description_section($id)
    {
        $data = DB::table('curriculum_subject_offering as a')
                ->join('subjects as b', 'b.id','=','a.subjectID')
                ->where('a.id',$id)
                ->first();
        return $data->subj_code." ".$data->subj_description." (".$data->section.")";
    }

    public function show_student_name($id)
    {
        $trainer = User::find($id);
        return $trainer->fname." ".$trainer->lname;
    }
    public function show_student_gender($id)
    {
        $trainer = Profile::find($id);
        return $trainer->gender;
    }
    public function view_assessorProfile(Request $request, $id)
    {
        $assessqualification = DB::table('assess_qualifications')
            ->join('qualification', 'qualification.id', '=', 'assess_qualifications.qualificationID')
            ->where('assess_qualifications.assessorID', $id)
            ->orderBy('assess_qualifications.id', 'desc')
            ->select(
                'qualification.*',
                'assess_qualifications.*',
                'assess_qualifications.id as assessqualID'
            )
            ->get();

        return view('admin.assessqualification_list', [
            'assessqualification' =>  $assessqualification,
            'page_title' => $this->show_assess_name($id)
        ]);
    }
    public function view_trainerProfile(Request $request, $id)
    {

        $trainerqualification = DB::table('trainer_qualifications')
            ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
            ->where('trainer_qualifications.trainerID', $id)
            ->where('trainer_qualifications.tq_type',2)
            ->orderBy('trainer_qualifications.id', 'desc')
            ->select(
                'qualification.*',
                'trainer_qualifications.*',
                'trainer_qualifications.id as trainqualID'
            )
            ->get();

        $trainertmc = DB::table('trainer_assessor_tmc')
            ->where('trainer_assessor_tmcID', $id)
            ->get();

        $trainernttc = DB::table('trainer_assessor_nttc')
            ->where('trainer_assessor_ID', $id)
            ->get();

        return view('admin.trainerqualification_list', [
            'trainerqualification' =>  $trainerqualification,
            'trainertmc' =>  $trainertmc,
            'trainernttc' =>  $trainernttc,
            'page_title' => $this->show_trainer_name($id)
        ]);
    }
    public function dropdownsubject(Request $request){
        $htmldata = $request->all();

        $data = DB::table('qualification')->get();
        return $data;
    }
    public function getAssessorsName(Request $request){
        $htmldata = $request->all();

        $data = DB::table('trainer_qualifications_assessor')
                ->where('trainer_qualifications_assessor.trainer_qualID',$htmldata['trainqualID'])
                ->get();
        return $data;
    }
    public function datatable_studentqualificationschedule_list($id)
    {
        $studentqualificationschedule = DB::table('qualification_enrollee')
            ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
            ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
            ->join('users', 'users.id', '=', 'trainer_qualifications.trainerID')
            ->where('qualification_enrollee.user_id', $id)
            ->where('trainer_qualifications.tq_type', 1)
            ->select(
                // Compute Trainor & Assessor Grades
                DB::raw('(SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) as trainor_grade'),
                DB::raw('(CASE
                    WHEN EXISTS (
                        SELECT 1
                        FROM qualification_enrollee_assessor_grades a
                        JOIN qualification_enrollee_assessor b
                            ON a.qual_enrollee_assessor_id = b.id
                        WHERE b.qual_enrollee_id = qualification_enrollee.id
                        AND a.remarks = "No Grade"
                    ) THEN "No Grade"

                    WHEN EXISTS (
                        SELECT 1
                        FROM qualification_enrollee_assessor_grades a
                        JOIN qualification_enrollee_assessor b
                            ON a.qual_enrollee_assessor_id = b.id
                        WHERE b.qual_enrollee_id = qualification_enrollee.id
                        AND a.remarks = "Not Yet Competent"
                    ) THEN "Not Yet Competent"

                    ELSE "Competent"
                END) AS assessor_grade_remarks'),
                // Remarks based on Trainor & Assessor Grades
                 DB::raw('CASE
                            WHEN (SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) = 0.00
                            THEN ""
                            WHEN (SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) < 4
                            THEN "Competent" ELSE "Not Competent"
                        END AS remarks_trainor'),

               /*  DB::raw('CASE
                            WHEN COALESCE((SELECT AVG(a.grades)
                                        FROM qualification_enrollee_assessor_grades a
                                        JOIN qualification_enrollee_assessor b
                                        ON a.qual_enrollee_assessor_id = b.id
                                        WHERE b.qual_enrollee_id = qualification_enrollee.id), 0) = 0.00
                            THEN ""
                            WHEN (SELECT AVG(a.grades)
                                FROM qualification_enrollee_assessor_grades a
                                JOIN qualification_enrollee_assessor b
                                ON a.qual_enrollee_assessor_id = b.id
                                WHERE b.qual_enrollee_id = qualification_enrollee.id) < 4
                            THEN "Competent" ELSE "Not Competent"
                        END AS remarks2'), */

                'qualification_enrollee.*',
                'qualification_enrollee.id as enrollID',
                DB::raw('CONCAT(fname, " ", mname, " ", lname) as fullname'),
                'qualification.*',
                'trainer_qualifications.*',
                'trainer_qualifications.id as trainqualID'
            )
            ->get();

        return DataTables::of($studentqualificationschedule)->make(true);
    }
    public function view_student_gradesfor_qualification(Request $request, $id)
    {

        return view('admin.studentgradesforqualification_list', [
            'trainerqualificationschedule' =>  "Sample Page Display",
            'page_title' => "Sample name",
            'stud_id' => $id
        ]);
    }
    public function student_H_dismissal(Request $request, $id)
    {
       /*  $trainerqualification = DB::table('qualification')
        ->join('trainer_qualifications', 'trainer_qualifications.qualificationID', '=', 'qualification.id')
        ->join('qualification_enrollee', 'qualification_enrollee.trainer_qualID', '=', 'trainer_qualifications.id')
        ->where('qualification_enrollee.id', $enroll)
        ->first();

        $qualification = $trainerqualification->qual_description;
        $sy = $trainerqualification->sy;*/

        return view('admin.student_h_dismissal', [
            'trainerqualificationschedule' =>  "Sample Page Display",
            'page_title' => $this->show_student_name($id),
            'gender' => $this->show_student_gender($id),
            'stud_id' => $id
        ]);
    }
    public function student_hd(Request $request, $id, $enroll)
    {
        $trainerqualification = DB::table('qualification')
        ->join('trainer_qualifications', 'trainer_qualifications.qualificationID', '=', 'qualification.id')
        ->join('qualification_enrollee', 'qualification_enrollee.trainer_qualID', '=', 'trainer_qualifications.id')
        ->where('qualification_enrollee.id', $enroll)
        ->first();

        $qualification = $trainerqualification->qual_description;
        $sy = $trainerqualification->sy;

        return view('admin.student_hd', [
            'trainerqualificationschedule' =>  "Sample Page Display",
            'page_title' => $this->show_student_name($id),
            'gender' => $this->show_student_gender($id),
            'stud_id' => $id,
            'qualification' => $qualification,
            'syenrolled' => $sy
        ]);
    }
    public function student_goodmoral(Request $request, $id, $enroll)
    {
        $trainerqualification = DB::table('qualification')
        ->join('trainer_qualifications', 'trainer_qualifications.qualificationID', '=', 'qualification.id')
        ->join('qualification_enrollee', 'qualification_enrollee.trainer_qualID', '=', 'trainer_qualifications.id')
        ->where('qualification_enrollee.id', $enroll)
        ->first();

        $qualification = $trainerqualification->qual_description;
        $sy = $trainerqualification->sy;

        return view('admin.student_goodmoral', [
            'trainerqualificationschedule' =>  "Sample Page Display",
            'page_title' => $this->show_student_name($id),
            'gender' => $this->show_student_gender($id),
            'stud_id' => $id,
            'qualification' => $qualification,
            'syenrolled' => $sy
        ]);
    }
    public function view_studentSchedules(Request $request, $id)
    {
        $trainerId = $id;

        $trainerqualificationschedule = DB::table('qualification_enrollee')
        ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
        ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
        ->where('qualification_enrollee.user_id', $id)
        ->where('trainer_qualifications.tq_type',1)
        ->select(
            'qualification_enrollee.*',
            'qualification.*',
            'trainer_qualifications.*', // Select all columns from 'trainer_qualifications' table
            'trainer_qualifications.id as trainqualID' // Select the 'name' column from 'qualification' table with an alias
        )
        ->get();

        return view('admin.studentqualificationschedule_list', [
            'trainerqualificationschedule' =>  $trainerqualificationschedule,
            'page_title' => $this->show_student_name($trainerId),
            'stud_id' => $id
        ]);
    }
    public function view_studentDiplomaTOR(Request $request, $id)
    {
        $trainerId = $id;
        $selectedSemSy = $this->getSemSyUserlogged2();
        $w_semester = optional($selectedSemSy)->w_semester;
        $w_sy = optional($selectedSemSy)->w_sy;

        $trainerqualificationschedule = DB::table('advising as a')
            ->join('advising_enrolled_subjects as b', 'b.advisingID', '=', 'a.id')
            ->join('curriculum_subject_offering as c', 'c.id', '=', 'b.subjectOfferingID')
            ->join('subjects as d', 'd.id', '=', 'c.subjectID')
            ->where('a.user_id', $id)
            ->where('a.adv_sy', $w_sy)
            ->where('a.adv_semester', $w_semester)
            ->get();

        $studentInformationInTOR = $this->getStudentInformationInTOR($id, $w_sy, $w_semester);
        $studentDiplomaInTOR = $this->getStudentDiplomaInTOR($id, $w_sy, $w_semester);
        $studentNameInTOR = $this->getStudentNameInTOR($id);
        return view('admin.diploma_TOR', [
            'stud_name' => $studentNameInTOR,
            'stud_info' => $studentInformationInTOR,
            'stud_diploma' => $studentDiplomaInTOR,
            'trainerqualificationschedule' =>  $trainerqualificationschedule,
            'page_title' => $this->show_student_name($trainerId),
            'stud_id' => $id
        ]);
    }
    public function view_studentEnrolledSubjects(Request $request, $id)
    {
        $studentId = $id; // Student user_id
        $selectedSemSy = $this->getSemSyUserlogged2();

        $query = DB::table('advising as a')
            ->join('advising_enrolled_subjects as b', 'b.advisingID', '=', 'a.id')
            ->join('curriculum_subject_offering as c', 'c.id', '=', 'b.subjectOfferingID')
            ->join('subjects as d', 'd.id', '=', 'c.subjectID')
            ->where('a.user_id', $studentId);

        if ($selectedSemSy) {
            $query->where('a.adv_sy', $selectedSemSy->w_sy)
                ->where('a.adv_semester', $selectedSemSy->w_semester);
        }

        $studentSubjects = $query->get();

        return view('admin.studentEnrolledSubjects_list', [
            'trainerqualificationschedule' =>  $studentSubjects,
            'page_title' => $this->show_student_name($studentId),
            'stud_id' => $studentId
        ]);
    }


    public function view_trainerSchedules(Request $request, $id)
    {
        $selectedSemSy = $this->getSemSyUserlogged2();
        if ($selectedSemSy) {
            $w_sy = optional($selectedSemSy)->w_sy;

            $trainerId = $id;

            $trainerqualificationschedule = DB::table('trainer_qualifications')
            ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
            ->where('trainer_qualifications.trainerID', $trainerId)
            ->where('trainer_qualifications.tq_type',1)
            ->where('trainer_qualifications.sy',$w_sy)
            ->select(
                'qualification.*',
                DB::raw('(SELECT COUNT(user_id) FROM qualification_enrollee WHERE trainer_qualID = trainer_qualifications.id) as userCount'),
                'trainer_qualifications.*',
                'trainer_qualifications.id as trainqualID'
            )
            ->get();

            return view('admin.trainerqualificationschedule_list', [
                'trainerqualificationschedule' =>  $trainerqualificationschedule,
                'page_title' => $this->show_trainer_name($trainerId)
            ]);
        }
    }

    public function view_trainerSubjectSchedules(Request $request, $id)
    {
        $selectedSemSy = $this->getSemSyUserlogged2();
        if ($selectedSemSy) {
            $w_semester = optional($selectedSemSy)->w_semester;
            $w_sy = optional($selectedSemSy)->w_sy;

            $trainerId = $id;

            $trainerqualificationschedule = DB::table('curriculum_subject_offering as a')
                ->join('subjects as b', 'b.id', '=', 'a.subjectID')
                ->join('users as c', 'c.id', '=', 'a.trainerID')
                ->where('c.id', $trainerId)
                ->where('a.status',1)
                ->where('a.sy',$w_sy)
                ->where('a.semester',$w_semester)
                ->select(
                    'a.*',
                    'b.*',
                    'c.*'
                )
                ->get();

            return view('admin.trainerqualificationSubjectschedule_list', [
                'trainerqualificationschedule' =>  $trainerqualificationschedule,
                'page_title' => $this->show_trainer_name($trainerId)
            ]);
        }
    }


    public function downloadgradestoword($id)
    {
        $w_sy = '2024-2025'; // adjust as needed
        $w_semester = '1st Semester'; // adjust as needed

        $trainerqualificationschedule = DB::table('advising_enrolled_subjects as a')
            ->join('advising as b', 'b.id', '=', 'a.advisingID')
            ->join('users as c', 'c.id', '=', 'b.user_id')
            ->join('curriculum_subject_offering as d', 'd.id', '=', 'a.subjectOfferingID')
            ->where('a.subjectOfferingID', $id)
            ->where('a.status', 1)
            ->where('b.adv_sy', $w_sy)
            ->where('b.adv_semester', $w_semester)
            ->select(
                'a.*',
                'b.*',
                'c.fname',
                'c.mname',
                'c.lname',
                'd.subject_code',
                'd.subject_title'
            )
            ->get();

        $pdf = Pdf::loadView('pdf.trainer_qualification_schedule', ['data' => $trainerqualificationschedule]);

        return $pdf->download('trainer_qualification_schedule.pdf');
    }

    public function view_trainerSubjectSchedulesEnrollee(Request $request, $id)
    {
        $selectedSemSy = $this->getSemSyUserlogged2();
        if ($selectedSemSy) {
            $w_semester = optional($selectedSemSy)->w_semester;
            $w_sy = optional($selectedSemSy)->w_sy;

            $trainerqualificationschedule = DB::table('advising_enrolled_subjects as a')
                ->join('advising as b', 'b.id', '=', 'a.advisingID')
                ->join('users as c', 'c.id', '=', 'b.user_id')
                ->join('curriculum_subject_offering as d', 'd.id', '=', 'a.subjectOfferingID')
                ->where('a.subjectOfferingID', $id)
                ->where('a.status',1)
                ->where('b.adv_sy',$w_sy)
                ->where('b.adv_semester',$w_semester)
                ->select(
                    'a.*',
                    'b.*',
                    'c.fname',
                    'c.mname',
                    'c.lname',
                    'd.*'
                )
                ->get();

            return view('admin.trainerSubjectscheduleEnrollee_list', [
                'trainerqualificationschedule' =>  $trainerqualificationschedule,
                'page_title' => $this->show_subject_code_description_section($id)
            ]);
        }
    }

    public function view_assessorSchedules(Request $request, $id)
    {

        $assessorId = $id; // Replace with the desired assessor_id

        /* $qualifications = DB::table('qualification_enrollee_assessor as a')
            ->join('qualification_enrollee as b', 'a.qual_enrollee_id', '=', 'b.id')
            ->join('trainer_qualifications as c', 'b.trainer_qualID', '=', 'c.id')
            ->join('qualification as e', 'c.qualificationID', '=', 'e.id')
            ->select('c.id as TrainerQualID', 'c.qualificationID', 'a.qual_enrollee_id')
            ->where('a.assessor_id', $assessorId)
            ->get(); */
        $qualifications = DB::table('qualification_enrollee_assessor as a')
            ->join('qualification_enrollee as b', 'a.qual_enrollee_id', '=', 'b.id')
            ->join('trainer_qualifications as c', 'b.trainer_qualID', '=', 'c.id')
            ->join('qualification as e', 'c.qualificationID', '=', 'e.id')
            ->select(
                'c.id as TrainerQualID',
                'c.date_finished',
                'c.date_assessment',
                'e.qual_description',
                'e.nc_type',
                'c.sy',
                'c.tq_status',
                'c.qualificationID',
                'a.qual_enrollee_id',
                'b.trainer_qualID',
                'a.assessor_id',
                DB::raw("(SELECT CONCAT(lname, ', ', COALESCE(fname, ''), ' ', mname) FROM users f WHERE f.id = c.trainerID ) as trainer_name"),
            )
            ->where('a.assessor_id', $id)
            ->get();

        // Use Laravel collection to filter unique TrainerQualID
        $uniqueQualifications = $qualifications->unique('TrainerQualID');

        return view('admin.assessorqualificationschedule_list', [
            'trainerqualificationschedule' =>  $uniqueQualifications,
            'page_title' => $this->show_assess_name($assessorId)
        ]);
    }
    public function view_trainerSchedules_enrollee(Request $request, $id)
    {
        $trainerSchedId = $id;
        $trainerqualificationscheduleEnrollee = DB::table('qualification_enrollee')
        ->where('trainer_qualID', $trainerSchedId)
        ->get();

         $trainerqualificationschedule = DB::table('trainer_qualifications')
        ->where('id', $trainerSchedId)
        ->get();


        return view('admin.trainerqualificationscheduleenrollee_list', [
            'trainerqualificationscheduleEnrollee' =>  $trainerqualificationscheduleEnrollee,
            'page_title' =>  $this->show_qualificationfromschedule_name($trainerSchedId),
            'qual_status' =>  $trainerqualificationschedule[0]->tq_status,
            'trainerSchedId' => $trainerSchedId,
        ]);
    }
    public function view_trainerQualification_enrollee(Request $request, $id)
    {
        $trainerSchedId = $id;
        $trainerqualificationscheduleEnrollee = DB::table('trainer_qualifications as q')
        ->join('qualification_enrollee as qe', 'q.id', '=', 'qe.trainer_qualID')
        ->where('qe.trainer_qualID', $trainerSchedId)
        ->get();

        return view('admin.trainerqualificationscheduleenrollee_list', [
            'trainerqualificationscheduleEnrollee' =>  $trainerqualificationscheduleEnrollee,
            'page_title' =>  $this->show_qualificationfromschedule_name($trainerSchedId),
        ]);
    }
    public function view_assessorSchedules_enrollee(Request $request, $id, $assessor)
    {
        $trainerSchedId = $id;
        $trainerqualificationscheduleEnrollee = DB::table('qualification_enrollee as a')
        ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
        ->where('b.assessor_id', $assessor)
        ->where('a.trainer_qualID', $trainerSchedId)
        ->get();

        return view('admin.assessorqualificationscheduleenrollee_list', [
            'trainerqualificationscheduleEnrollee' =>  $trainerqualificationscheduleEnrollee,
            'page_title' =>  $this->show_qualificationfromschedule_name($trainerSchedId),
        ]);
    }
    public function show_qualificationfromschedule_name($id)
    {
        $trainerqualification = DB::table('trainer_qualifications')
        ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
        ->where('trainer_qualifications.id', $id)
        ->first();

        return $trainerqualification->qual_code;
    }
    public function view_trainer()
    {
       /*  $trainer = DB::table('trainer')->get(); */
        $trainer = User::whereHas('roles', function ($query) {
            $query->where('id', 5);
        })->get();
        return view('admin.trainer_list', [
            'trainer' =>  $trainer,
            'page_title' => 'Trainer'
        ]);
    }
    public function view_assessor()
    {
       /*  $trainer = DB::table('assessor')->get(); */
        $assessor = User::whereHas('roles', function ($query) {
            $query->where('id', 6);
        })->get();

        return view('admin.assessor_list', [
            'assessor' =>  $assessor,
            'page_title' => 'Assessor'
        ]);
    }
    public function view_users()
    {
        $users = User::whereHas('roles', function ($query) {
            $query->whereNotIn('id', [4, 6]);
        })->get();

        return view('admin.users_list', [
            'users' =>  $users,
            'page_title' => 'Users'
        ]);
    }
    public function show_student_update($id)
    {
        $student = User::find($id);
        return view('student.update', [
            'student' =>  $student,
            'page_title' => $student->fname." ".$student->lname
        ]);

    }
    public function datatable_diploma_list($status = null)
    {
        $diploma = DB::table('diploma')->orderBy('id', 'desc')->get();
        return DataTables::of($diploma)->make(true);

    }
    public function datatable_diploma_curriculum_list($id)
    {
        $diplomaCurriculum = DB::table('diploma_curriculum as a')
                ->join('diploma as b', 'b.id', '=', 'a.diplomaID')
                ->where('a.diplomaID', $id)
                ->select(
                    'a.*',
                    'b.name'
                )
                ->orderBy('a.id', 'desc')
                ->get();
        return DataTables::of($diplomaCurriculum)->make(true);

    }
    public function datatable_diploma_curriculum_subjects_list($id)
    {

        $results = DB::table('curriculum_subjects as a')
                ->join('diploma_curriculum as b', 'b.id', '=', 'a.diplomaCurriculumID')
                ->join('subjects as c', 'c.id', '=', 'a.subjectID')
                ->where('b.id', '=', $id)
                ->where('a.status', '=', 1)
                ->select(
                    'c.id as subjectID',
                    'c.subj_code',
                    'c.subj_description',
                    'c.lec_units',
                    'c.lab_units',
                    'c.credit',
                    'a.*'
                    )
                ->orderBy('a.id', 'asc')
                ->get();
        return DataTables::of($results)->make(true);

    }

    public function datatable_subject_offering_list($id)
    {
        $selectedSemSy = $this->getSemSyUserlogged2();

        if ($selectedSemSy) {
            $w_semester = optional($selectedSemSy)->w_semester;
            $w_sy = optional($selectedSemSy)->w_sy;
            $results = DB::table('curriculum_subject_offering as a')
                ->join('diploma_curriculum as b', 'b.id', '=', 'a.diplomaCurriculumID')
                ->join('subjects as c', 'c.id', '=', 'a.subjectID')
                ->where('b.id', '=', $id)
                ->where('a.status', '=', 1)
                ->where('a.semester', '=', $w_semester)
                ->where('a.sy', '=', $w_sy)
                ->select(
                    'c.id as subjectID',
                    'c.subj_code',
                    'c.subj_description',
                    'a.*',
                    DB::raw("(SELECT CONCAT(lname, ', ', COALESCE(fname, ''), ' ', mname) FROM users f WHERE f.id = a.trainerID ) as trainer_name"),
                )
                ->orderBy('a.id', 'asc')
                ->get();

            return DataTables::of($results)->make(true);
        } else {
            return DataTables::of([])->make(true);
        }

    }

    public function datatable_subject_list($status = null)
    {
        $subject = DB::table('subjects as s')
            ->leftJoin('subject_prerequisites as sp', 'sp.subject_id', '=', 's.id')
            ->leftJoin('subjects as ps', 'ps.id', '=', 'sp.prerequisite_subject_id')
            ->select(
                's.id',
                's.subj_code',
                's.subj_description',
                's.lec_units',
                's.lab_units',
                's.units',
                's.credit',
                's.custom_prerequisite',
                's.subj_status',
                DB::raw("GROUP_CONCAT(DISTINCT ps.subj_code SEPARATOR ', ') as prerequisites")
            )
            ->groupBy(
                's.id',
                's.subj_code',
                's.subj_description',
                's.lec_units',
                's.lab_units',
                's.units',
                's.credit',
                's.custom_prerequisite',
                's.subj_status'
            )
            ->orderBy('s.id', 'desc')
            ->get();

        return DataTables::of($subject)->make(true);

    }
    public function datatable_qualification_list($status = null)
    {
        $qualification = DB::table('qualification')->orderBy('id', 'desc')->get();
        return DataTables::of($qualification)->make(true);

    }
    public function datatable_active_qualification_list($status = null)
    {
        $qualification = DB::table('qualification')
            ->where('qual_status', 1)
            ->orderBy('id', 'desc')
            ->get();

        return DataTables::of($qualification)->make(true);

    }
    public function datatable_view_user_list($status = null)
    {
        $qualification = DB::table('dop_request as a')
                ->orderBy('id', 'desc')
                ->get();
        return DataTables::of($qualification)->make(true);
    }
    public function datatable_view_user_query_list($id)
    {

        $qualification = DB::table('dop_request_query as a')
                ->select(
                    'a.*',
                    DB::raw('(SELECT b.created_at FROM dop_request as b WHERE b.id = a.dopRequestID) as created_at'),
                   )
                ->where('dopRequestID',$id)
                ->orderBy('id', 'desc')
                ->get();
        return DataTables::of($qualification)->make(true);
    }
    public function datatable_qualification_competencies_list($id)
    {
        $qualificationcompetencies = DB::table('qualification_competencies')
                ->where('qual_id', $id)
                ->get();
        return DataTables::of($qualificationcompetencies)->make(true);
    }
    public function datatable_schedule_list($status = null)
    {
        $qualification = DB::table('qualification')->orderBy('id', 'desc')->get();
        return DataTables::of($qualification)->make(true);
    }
    public function datatable_trainer_list($status = null)
    {
       /*  $trainer = DB::table('trainer')->orderBy('id', 'desc')->get(); */
       $trainer = User::whereHas('roles', function ($query) {
        $query->where('id', 5);
        })->orderBy('id', 'desc')->get();
        return DataTables::of($trainer)->make(true);

    }
    public function datatable_assessor_list($status = null)
    {
        $assessor = User::whereHas('roles', function ($query) {
            $query->where('id', 6);
            })->orderBy('id', 'desc')->get();
            return DataTables::of($assessor)->make(true);

    }
    public function datatable_users_list($status = null)
    {
        $users = User::with('roles')
            ->whereHas('roles', function ($query) {
                $query->whereNotIn('id', [4, 6]);
            })->orderBy('id', 'desc')->get();
        return DataTables::of($users)->make(true);

    }
    public function dropdown_student_list(Request $request)
    {
        $htmldata = $request->all();

        $data = DB::table('users')->where('roles_id',4)->get();
        return $data;
    }
    public function dropdown_student_advised_list(Request $request)
    {
        $htmldata = $request->all();

        $selectedSemSy = $this->getSemSyUserlogged2();
        if ($selectedSemSy) {
            $w_sy = optional($selectedSemSy)->w_sy;
            $w_semester = optional($selectedSemSy)->w_semester;

            $data = DB::table('advising as a')
                    ->join('users as b', 'b.id', '=', 'a.user_id')
                    ->where('b.roles_id', 4)
                    ->where('a.adv_semester', $w_semester)
                    ->where('a.adv_sy', $w_sy)
                    ->get();
            return $data;
        }
    }
    public function dropdown_assessor_list(Request $request)
    {
        $htmldata = $request->all();

        $data = DB::table('users')
            ->where('roles_id', 6)
            ->where('status', 1)
            ->get();

        return $data;
;
    }
    public function dropdown_diploma_list(Request $request)
    {
        $htmldata = $request->all();

        $data = DB::table('diploma')->where('status',1)->get();
        return $data;
    }
    public function dropdown_trainer_list(Request $request)
    {
        $htmldata = $request->all();

        $data = DB::table('users')
        ->where('roles_id', 5)
        ->where('status', 1)
        ->get();

    return $data;
        return $data;
    }
    public function dropdown_subject_list(Request $request)
    {
        $htmldata = $request->all();

        $data = DB::table('subjects')
            ->where('subj_status', 1);

        /* if ($request->filled('exclude')) {
            $data->where('id', '<>', $request->input('exclude'));
        } */

        return $data->get();
    }

    public function getSubjectDetails($id)
    {
        $subject = Subjects::with('prerequisites')->find($id);

        if (!$subject) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Subject not found!'
            ], 404);
        }

        return response()->json([
            'id' => $subject->id,
            'subj_code' => $subject->subj_code,
            'subj_description' => $subject->subj_description,
            'lec_units' => $subject->lec_units,
            'lab_units' => $subject->lab_units,
            'credit' => $subject->credit,
            'custom_prerequisite' => $subject->custom_prerequisite,
            'prerequisite_ids' => $subject->prerequisites->pluck('id')->toArray(),
            'subj_status' => $subject->subj_status,
        ], 200);
    }
    public function dropdown_subject_in_curr_list(Request $request, $id)
    {
        $htmldata = $request->all();

        $data = DB::table('curriculum_subjects as a')
                ->join('subjects as b', 'b.id', '=', 'a.subjectID')
                ->where('a.diplomaCurriculumID',$id)
                ->where('a.status',1)
                ->get();
        return $data;
    }
    public function dropdown_subject_offered_list()
    {
        $selectedSemSy = $this->getSemSyUserlogged2();

        $w_sy = optional($selectedSemSy)->w_sy;
        $w_semester = optional($selectedSemSy)->w_semester;

        $data = DB::table('curriculum_subject_offering as a')
                ->join('subjects as b', 'b.id', '=', 'a.subjectID')
                ->where('a.semester',$w_semester)
                ->where('a.sy',$w_sy)
                ->where('a.status',1)
                ->select(
                    'a.*',
                    'b.*',
                    'a.id as csoID'
                )
                ->get();

        return $data;
    }
    public function get_distinct_sections_by_diploma($diplomaID)
    {
        $selectedSemSy = $this->getSemSyUserlogged2();

        $w_sy = optional($selectedSemSy)->w_sy;
        $w_semester = optional($selectedSemSy)->w_semester;

        // Get all curriculum IDs for this diploma
        $curriculumIds = DB::table('diploma_curriculum')
                ->where('diplomaID', $diplomaID)
                ->pluck('id')
                ->toArray();

        // Get all subject offerings for those curriculums
        $allOfferings = DB::table('curriculum_subject_offering as cso')
                ->whereIn('cso.diplomaCurriculumID', $curriculumIds)
                ->where('cso.semester', $w_semester)
                ->where('cso.sy', $w_sy)
                ->where('cso.status', 1)
                ->select('cso.section')
                ->get()
                ->toArray();

        // Get distinct sections using PHP
        $sections = [];
        foreach ($allOfferings as $offering) {
            if (!in_array($offering->section, $sections)) {
                $sections[] = $offering->section;
            }
        }

        sort($sections);

        // Convert back to objects for consistency
        $data = collect($sections)->map(function($section) {
            return (object)['section' => $section];
        });

        return $data;
    }
    public function retrieve_student_name_and_diploma(Request $request, $id)
    {
        $htmldata = $request->all();

        $selectedSemSy = $this->getSemSyUserlogged2();

        $w_sy = optional($selectedSemSy)->w_sy;
        $w_semester = optional($selectedSemSy)->w_semester;

        $data = DB::table('users as a')
                ->join('advising as b', 'b.user_id', '=', 'a.id')
                ->join('diploma as c', 'c.id', '=', 'b.diplomaID')
                ->where('b.user_id',$htmldata['id'])
                ->where('b.status',1)
                ->where('b.adv_semester',$w_semester)
                ->where('b.adv_sy',$w_sy)
                ->select(
                    'a.*',
                    'b.*',
                    'c.*',
                    'b.id as advisingID'
                )
                ->first();
        return $data;
    }
    public function datatable_viewgrades_list2(Request $request)
    {
        $htmldata = $request->all();

        $enrolleegrade = DB::table('enrollee_grade')
                ->join('qualification_competencies', 'qualification_competencies.id', '=', 'enrollee_grade.qual_comp_id')
                ->where('enrollee_grade.qual_enrollee_id', $htmldata['id'])
                ->select(
                    'enrollee_grade.*',
                    'qualification_competencies.*',
                    'enrollee_grade.id as enrollID'
                )
                ->get();
        return $enrolleegrade;

    }

    public function datatable_viewgrades_list($id)
    {
        $enrolleegrade = DB::table('enrollee_grade')
                ->join('qualification_competencies', 'qualification_competencies.id', '=', 'enrollee_grade.qual_comp_id')
                ->where('enrollee_grade.qual_enrollee_id', $id)
                ->select(
                    'enrollee_grade.*',
                    'qualification_competencies.*',
                    'enrollee_grade.id as enrollID'
                )
                ->get();
        return DataTables::of($enrolleegrade)->make(true);
    }

    public function datatable_viewgrades_list_assessor($id)
    {
        $enrolleegrade = DB::table('qualification_enrollee_assessor_grades as a')
            ->join('qualification_enrollee_assessor as b', 'b.id', '=', 'a.qual_enrollee_assessor_id')
            ->join('qualification_competencies as c', 'c.id', '=', 'a.qual_comp_id')
            ->where('a.qual_enrollee_assessor_id', $id)
            ->select(
                'a.id as ID',
                'a.remarks',
                'c.comp_category',
                'c.comp_desc'
            )
            ->get();
        return DataTables::of($enrolleegrade)->make(true);
    }

    public function datatable_trainerqualification_list($id)
    {
        $trainerqualification = DB::table('trainer_qualifications')
                ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
                ->where('trainer_qualifications.trainerID', $id)
                ->where('trainer_qualifications.tq_type',2)
                ->orderBy('trainer_qualifications.id', 'desc')
                ->select(
                    'qualification.*',
                    'trainer_qualifications.*', // Select all columns from 'trainer_qualifications' table
                    'trainer_qualifications.id as trainqualID' // Select the 'name' column from 'qualification' table with an alias
                )
                ->get();
        return DataTables::of($trainerqualification)->make(true);

    }
    public function datatable_trainernttc_list($id)
    {
        $trainerassessornttc = DB::table('trainer_assessor_nttc')
                ->join('qualification', 'qualification.id', '=', 'trainer_assessor_nttc.qualificationID')
                ->where('trainer_assessor_nttc.trainer_assessor_ID', $id)
                ->where('trainer_assessor_nttc.owner_type',"Trainer")
                ->orderBy('trainer_assessor_nttc.id', 'desc')
                ->select(
                    'qualification.*',
                    'trainer_assessor_nttc.*', // Select all columns from 'trainer_qualifications' table
                    'trainer_assessor_nttc.id as train_assessor_nttc_ID' // Select the 'name' column from 'qualification' table with an alias
                )
                ->get();
        return DataTables::of($trainerassessornttc)->make(true);

    }
    public function datatable_assessornttc_list($id)
    {
        $trainerassessornttc = DB::table('trainer_assessor_nttc')
                ->join('qualification', 'qualification.id', '=', 'trainer_assessor_nttc.qualificationID')
                ->where('trainer_assessor_nttc.trainer_assessor_ID', $id)
                ->where('trainer_assessor_nttc.owner_type',"Assessor")
                ->orderBy('trainer_assessor_nttc.id', 'desc')
                ->select(
                    'qualification.*',
                    'trainer_assessor_nttc.*', // Select all columns from 'trainer_qualifications' table
                    'trainer_assessor_nttc.id as train_assessor_ID' // Select the 'name' column from 'qualification' table with an alias
                )
                ->get();
        return DataTables::of($trainerassessornttc)->make(true);

    }
    public function datatable_trainertmc_list($id)
    {
        $trainerassessortmc = DB::table('trainer_assessor_tmc')
                ->where('trainer_assessor_tmc.trainer_assessor_tmcID', $id)
                ->where('trainer_assessor_tmc.owner_type',"Trainer")
                ->orderBy('trainer_assessor_tmc.id', 'desc')
                ->select(
                    'trainer_assessor_tmc.*', // Select all columns from 'trainer_qualifications' table
                    'trainer_assessor_tmc.id as train_assessor_tmcID_table' // Select the 'name' column from 'qualification' table with an alias
                )
                ->get();
        return DataTables::of($trainerassessortmc)->make(true);
    }
    public function datatable_assessortmc_list($id)
    {
        $trainerassessortmc = DB::table('trainer_assessor_tmc')
                ->where('trainer_assessor_tmc.trainer_assessor_tmcID', $id)
                ->where('trainer_assessor_tmc.owner_type',"Assessor")
                ->orderBy('trainer_assessor_tmc.id', 'desc')
                ->select(
                    'trainer_assessor_tmc.*', // Select all columns from 'trainer_qualifications' table
                    'trainer_assessor_tmc.id as train_assessor_tmcID_table' // Select the 'name' column from 'qualification' table with an alias
                )
                ->get();
        return DataTables::of($trainerassessortmc)->make(true);
    }
    public function datatable_assessorqualification_list($id)
    {
        $assessqualification = DB::table('assess_qualifications')
            ->join('qualification', 'qualification.id', '=', 'assess_qualifications.qualificationID')
            ->where('assess_qualifications.assessorID', $id)
            ->orderBy('assess_qualifications.id', 'desc')
            ->select(
                'qualification.*',
                'assess_qualifications.*',
                'assess_qualifications.id as assessqualID'
            )
            ->get();
        return DataTables::of($assessqualification)->make(true);

    }
    public function datatables_studentqualificationschedule_list($id)
    {
        try {
        $trainerqualificationschedule = DB::table('qualification_enrollee')
            ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
            ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
            ->join('users', 'users.id', '=', 'trainer_qualifications.trainerID')
            ->where('qualification_enrollee.user_id', $id)
            ->where('trainer_qualifications.tq_type',1)
            ->select(
                'qualification_enrollee.*',
                'qualification.*',
                    DB::raw('(SELECT COUNT(user_id) FROM qualification_enrollee WHERE trainer_qualID = trainer_qualifications.id) as userCount'),
                    DB::raw('CONCAT(fname, " ", mname, " ", lname) as fullname'),
                'trainer_qualifications.*', // Select all columns from 'trainer_qualifications' table
                'trainer_qualifications.id as trainqualID' // Select the 'name' column from 'qualification' table with an alias
            )
            ->get();
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
        return DataTables::of($trainerqualificationschedule)->make(true);
    }
    public function enrollNewOfferedSubjects(Request $request){

        $quer = DB::table('advising_enrolled_subjects')
            ->where('advisingID', $request->input('advisingID'))
            ->where('subjectOfferingID', $request->input('subjectOfferingID'))
            ->where('status', 1)
            ->get();

        if($quer->count() > 0){
            return response()->json([
                'status' => 'failed',
                'message' => 'Subject already enrolled!'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedSubject = $request->validate([
                    'advisingID' => 'required|numeric',
                    'subjectOfferingID' => 'required|numeric',
                    'grade' => 'required|numeric',
                    'status' => 'required|numeric'
                ]);
                $subject = AdvisingEnrolledSubjects::create($validatedSubject);

                if($subject){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Subject Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }
    public function datatable_studentenrolledsubjects_list($id)
    {
        try {
            $selectedSemSy = $this->getSemSyUserlogged2();
            $w_semester = optional($selectedSemSy)->w_semester;
            $w_sy = optional($selectedSemSy)->w_sy;
            $trainerqualificationschedule = DB::table('advising as a')
                ->join('advising_enrolled_subjects as b', 'b.advisingID', '=', 'a.id')
                ->join('curriculum_subject_offering as c', 'c.id', '=', 'b.subjectOfferingID')
                ->join('subjects as d', 'd.id', '=', 'c.subjectID')
                ->join('users as e', 'e.id', '=', 'c.trainerID')
                ->where('a.user_id', $id)
                ->where('a.adv_sy', $w_sy)
                ->where('a.adv_semester', $w_semester)
                ->select(
                    'a.*',
                    'b.id as aesID',
                    'b.advisingID',
                    'b.subjectOfferingID',
                    'b.grade',
                    'b.status as aes_status',
                    'c.*',
                    'd.*',
                    'b.created_at as xdate',
                    DB::raw('CONCAT(e.fname, " ", e.mname, " ", e.lname) as fullname'),
                    DB::raw('b.id as id')
                    )
                ->get();
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
        return DataTables::of($trainerqualificationschedule)->make(true);
    }

    public function datatable_studentenrolledsubjects_registration_list($id)
    {
        try {
            $selectedSemSy = $this->getSemSyUserlogged2();
            $w_semester = optional($selectedSemSy)->w_semester;
            $w_sy = optional($selectedSemSy)->w_sy;
            $trainerqualificationschedule = DB::table('advising_enrolled_subjects as a')
                ->join('advising as b', 'b.id', '=', 'a.advisingID')
                ->join('curriculum_subject_offering as c', 'c.id', '=', 'a.subjectOfferingID')
                ->join('subjects as d', 'd.id', '=', 'c.subjectID')
                ->join('users as e', 'e.id', '=', 'c.trainerID')
                ->where('a.advisingID', $id)
               // ->where('a.status',1)
                ->where('b.adv_sy', $w_sy)
                ->where('b.adv_semester', $w_semester)
                ->select('a.*','b.*','c.*','d.*','e.*','a.id as aesID','a.status as aes_status')
                ->get();
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
        return DataTables::of($trainerqualificationschedule)->make(true);
    }

    public function datatable_trainerqualificationschedule_list($id)
    {
        $selectedSemSy = $this->getSemSyUserlogged2();
        if ($selectedSemSy) {
            $w_sy = optional($selectedSemSy)->w_sy;
            $trainerqualificationschedule = DB::table('trainer_qualifications')
                    ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
                    //->join('qualification_enrollee', 'qualification_enrollee.trainer_qualID', '=', 'trainer_qualifications.id')
                    ->where('trainer_qualifications.trainerID', $id)
                    ->where('trainer_qualifications.tq_type',1)
                    ->where('trainer_qualifications.sy',$w_sy)
                    ->select(
                        'qualification.*',
                        DB::raw('(SELECT COUNT(user_id) FROM qualification_enrollee WHERE trainer_qualID = trainer_qualifications.id) as userCount'),
                        'trainer_qualifications.*', // Select all columns from 'trainer_qualifications' table
                        'trainer_qualifications.id as trainqualID', // Select the 'name' column from 'qualification' table with an alias
                        )
                    ->get();
            return DataTables::of($trainerqualificationschedule)->make(true);
        } else {
            return DataTables::of([])->make(true);
        }
    }

    public function datatable_trainerqualificationSubjectschedule_list($id)
    {
        $selectedSemSy = $this->getSemSyUserlogged2();
        if ($selectedSemSy) {
            $w_semester = optional($selectedSemSy)->w_semester;
            $w_sy = optional($selectedSemSy)->w_sy;

            $trainerId = $id;

            $trainerqualificationschedule = DB::table('curriculum_subject_offering as a')
            ->join('subjects as b', 'b.id', '=', 'a.subjectID')
            ->join('users as c', 'c.id', '=', 'a.trainerID')
            ->where('c.id', $trainerId)
            ->where('a.status',1)
            ->where('a.semester',$w_semester)
            ->where('a.sy',$w_sy)
            ->select(
                'a.*',
                'b.*',
                'c.*' ,
                'a.id as subOfferingID',
                DB::raw("(SELECT name FROM diploma d, diploma_curriculum e WHERE d.id = e.diplomaID and e.id = a.diplomaCurriculumID ) as diploma_name"),
            )
            ->get();
            return DataTables::of($trainerqualificationschedule)->make(true);
        } else {
            return DataTables::of([])->make(true);
        }
    }

    public function datatable_trainerSubjectscheduleEnrollee_list($id)
    {
        $selectedSemSy = $this->getSemSyUserlogged2();
        if ($selectedSemSy) {
            $w_semester = optional($selectedSemSy)->w_semester;
            $w_sy = optional($selectedSemSy)->w_sy;

            $trainerqualificationschedule = DB::table('advising_enrolled_subjects as a')
                ->join('advising as b', 'b.id', '=', 'a.advisingID')
                ->join('users as c', 'c.id', '=', 'b.user_id')
                ->join('curriculum_subject_offering as d', 'd.id', '=', 'a.subjectOfferingID')
                ->where('a.subjectOfferingID', $id)
                //->where('a.status',1)
                ->where('b.adv_sy',$w_sy)
                ->where('b.adv_semester',$w_semester)
                ->select(
                    'a.id as aesID',
                    'a.*',
                    'b.*',
                    'd.*',
                    DB::raw("CONCAT(c.lname, ', ', c.fname, ' ', c.mname) as fullname")
                )
                ->get();

            return DataTables::of($trainerqualificationschedule)->make(true);
        } else {
            return DataTables::of([])->make(true);
        }
    }

    public function datatable_assessorassessmentschedule_list($id)
    {

         $qualifications = DB::table('qualification_enrollee_assessor as a')
            ->join('qualification_enrollee as b', 'a.qual_enrollee_id', '=', 'b.id')
            ->join('trainer_qualifications as c', 'b.trainer_qualID', '=', 'c.id')
            ->join('qualification as e', 'c.qualificationID', '=', 'e.id')
            ->select(
                'c.id as TrainerQualID',
                'c.date_finished',
                'c.date_assessment',
                'e.qual_description',
                'e.nc_type',
                'c.sy',
                'c.tq_status',
                'c.qualificationID',
                'a.qual_enrollee_id',
                'b.trainer_qualID',
                'a.assessor_id',
                DB::raw("(SELECT CONCAT(lname, ', ', COALESCE(fname, ''), ' ', mname) FROM users f WHERE f.id = c.trainerID ) as trainer_name"),
            )
            ->where('a.assessor_id', $id)
            ->get();

        // Use Laravel collection to filter unique TrainerQualID
        $uniqueQualifications = $qualifications->unique('TrainerQualID');

        return DataTables::of($uniqueQualifications)->make(true);
    }
    public function datatable_trainerqualificationscheduleenrollee_list($id)
    {
        $loggedUser = Auth::user();
        $roleId = $loggedUser->roles_id; // get the logged-in user's role_id

        $trainerqualificationscheduleenrollee = DB::table('qualification_enrollee')
                ->join('users', 'users.id', '=', 'qualification_enrollee.user_id')
                ->where('qualification_enrollee.trainer_qualID', $id)
                ->orderBy('qualification_enrollee.id', 'desc')
                ->select(
                    'users.*',
                    'qualification_enrollee.*', // Select all columns from 'trainer_qualifications' table
                    'qualification_enrollee.id as enrollID', // Select the 'name' column from 'qualification' table with an alias
                    DB::raw("(SELECT a.id FROM qualification_enrollee_assessor a, users b WHERE a.assessor_id = b.id and a.qual_enrollee_id = qualification_enrollee.id LIMIT 1) as enroll_assessor_id"),
                    DB::raw("(SELECT assessor_id FROM qualification_enrollee_assessor a, users b WHERE a.assessor_id = b.id and a.qual_enrollee_id = qualification_enrollee.id LIMIT 1) as assessor_id"),
                    DB::raw("(SELECT CONCAT(b.lname, ', ', COALESCE(b.fname, ''), ' ', COALESCE(b.mname, '')) FROM qualification_enrollee_assessor a JOIN users b ON a.assessor_id = b.id WHERE a.qual_enrollee_id = qualification_enrollee.id LIMIT 1) AS assessor_name"),
                    DB::raw('(SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) as average'),
                    // Calculate assessor remarks - check only the most recent assessor assignment that has completed grades
                    DB::raw('(SELECT CASE
                        WHEN NOT EXISTS (
                            SELECT 1 FROM qualification_enrollee_assessor b
                            WHERE b.qual_enrollee_id = qualification_enrollee.id
                        ) THEN ""
                        ELSE (
                            SELECT CASE
                                WHEN NOT EXISTS (
                                    SELECT 1 FROM qualification_enrollee_assessor_grades a
                                    WHERE a.qual_enrollee_assessor_id = (
                                        SELECT b.id FROM qualification_enrollee_assessor b
                                        WHERE b.qual_enrollee_id = qualification_enrollee.id
                                        AND NOT EXISTS (
                                            SELECT 1 FROM qualification_enrollee_assessor_grades a2
                                            WHERE a2.qual_enrollee_assessor_id = b.id
                                            AND (a2.remarks = "No Grade" OR a2.remarks IS NULL OR a2.remarks = "")
                                        )
                                        ORDER BY b.id DESC
                                        LIMIT 1
                                    )
                                ) THEN ""
                                WHEN EXISTS (
                                    SELECT 1 FROM qualification_enrollee_assessor_grades a
                                    WHERE a.qual_enrollee_assessor_id = (
                                        SELECT b.id FROM qualification_enrollee_assessor b
                                        WHERE b.qual_enrollee_id = qualification_enrollee.id
                                        AND NOT EXISTS (
                                            SELECT 1 FROM qualification_enrollee_assessor_grades a2
                                            WHERE a2.qual_enrollee_assessor_id = b.id
                                            AND (a2.remarks = "No Grade" OR a2.remarks IS NULL OR a2.remarks = "")
                                        )
                                        ORDER BY b.id DESC
                                        LIMIT 1
                                    )
                                    AND a.remarks = "Absent"
                                ) THEN "Absent"
                                WHEN EXISTS (
                                    SELECT 1 FROM qualification_enrollee_assessor_grades a
                                    WHERE a.qual_enrollee_assessor_id = (
                                        SELECT b.id FROM qualification_enrollee_assessor b
                                        WHERE b.qual_enrollee_id = qualification_enrollee.id
                                        AND NOT EXISTS (
                                            SELECT 1 FROM qualification_enrollee_assessor_grades a2
                                            WHERE a2.qual_enrollee_assessor_id = b.id
                                            AND (a2.remarks = "No Grade" OR a2.remarks IS NULL OR a2.remarks = "")
                                        )
                                        ORDER BY b.id DESC
                                        LIMIT 1
                                    )
                                    AND a.remarks = "Not Yet Competent"
                                ) THEN "Not Yet Competent"
                                WHEN EXISTS (
                                    SELECT 1 FROM qualification_enrollee_assessor_grades a
                                    WHERE a.qual_enrollee_assessor_id = (
                                        SELECT b.id FROM qualification_enrollee_assessor b
                                        WHERE b.qual_enrollee_id = qualification_enrollee.id
                                        AND NOT EXISTS (
                                            SELECT 1 FROM qualification_enrollee_assessor_grades a2
                                            WHERE a2.qual_enrollee_assessor_id = b.id
                                            AND (a2.remarks = "No Grade" OR a2.remarks IS NULL OR a2.remarks = "")
                                        )
                                        ORDER BY b.id DESC
                                        LIMIT 1
                                    )
                                    AND a.remarks = "Competent"
                                ) AND NOT EXISTS (
                                    SELECT 1 FROM qualification_enrollee_assessor_grades a
                                    WHERE a.qual_enrollee_assessor_id = (
                                        SELECT b.id FROM qualification_enrollee_assessor b
                                        WHERE b.qual_enrollee_id = qualification_enrollee.id
                                        AND NOT EXISTS (
                                            SELECT 1 FROM qualification_enrollee_assessor_grades a2
                                            WHERE a2.qual_enrollee_assessor_id = b.id
                                            AND (a2.remarks = "No Grade" OR a2.remarks IS NULL OR a2.remarks = "")
                                        )
                                        ORDER BY b.id DESC
                                        LIMIT 1
                                    )
                                    AND a.remarks != "Competent"
                                    AND a.remarks != "No Grade"
                                    AND a.remarks != "Absent"
                                    AND a.remarks IS NOT NULL
                                    AND a.remarks != ""
                                ) THEN "Competent"
                                ELSE ""
                            END
                        )
                    END) as remarks'),
                    DB::raw('(SELECT CASE WHEN MAX(grades >=5 ) THEN TRUE ELSE FALSE END AS result FROM enrollee_grade WHERE enrollee_grade.qual_enrollee_id = qualification_enrollee.id ) as resultss'),
                    DB::raw("
                            CASE
                                WHEN (
                                    SELECT COUNT(*)
                                    FROM enrollee_grade eg
                                    WHERE eg.qual_enrollee_id = qualification_enrollee.id
                                ) = 0
                                OR (
                                    SELECT AVG(grades)
                                    FROM enrollee_grade eg
                                    WHERE eg.qual_enrollee_id = qualification_enrollee.id
                                ) = 0.00
                                THEN 'No Grade'

                                WHEN EXISTS (
                                    SELECT 1
                                    FROM enrollee_grade eg
                                    WHERE eg.qual_enrollee_id = qualification_enrollee.id
                                    AND eg.grades = 3.00
                                )
                                THEN 'Not Yet Competent'

                                WHEN NOT EXISTS (
                                    SELECT 1
                                    FROM enrollee_grade eg
                                    WHERE eg.qual_enrollee_id = qualification_enrollee.id
                                    AND eg.grades NOT IN (1,2)
                                )
                                THEN 'Competent'

                                ELSE 'Not Yet Competent'
                            END AS remarks_trainor
                        "),

                    DB::raw("'$roleId' as logged_role_id"),
                    DB::raw("(SELECT tq_status FROM trainer_qualifications WHERE id = ".$id."  LIMIT 1) as tqq_status")
                     // ➕ Include logged-in user roles_id as static value in dataset
                    )
                ->get();
        return DataTables::of($trainerqualificationscheduleenrollee)->make(true);
    }
    public function datatable_assessorqualificationscheduleenrollee_list($id,$assessor)
    {
        $trainerqualificationscheduleenrollee = DB::table('qualification_enrollee')
            ->join('users', 'users.id', '=', 'qualification_enrollee.user_id')
            ->leftJoin('qualification_enrollee_assessor', 'qualification_enrollee_assessor.qual_enrollee_id', '=', 'qualification_enrollee.id')
            ->leftJoin('users as assessor', 'assessor.id', '=', 'qualification_enrollee_assessor.assessor_id')

            ->where('qualification_enrollee.trainer_qualID', $id)
            ->where('qualification_enrollee_assessor.assessor_id', $assessor)

            ->orderBy('qualification_enrollee.id', 'desc')

            ->select(
                'users.id as user_id',
                'qualification_enrollee.id as enrollID',
                'users.fname',
                'users.mname',
                'users.lname',
                'qualification_enrollee.*',
                'qualification_enrollee_assessor.id as enroll_assessor_id',
                'qualification_enrollee_assessor.assessor_id',
                DB::raw("CONCAT(assessor.lname, ', ', assessor.fname, ' ', assessor.mname) as assessor_name"),
                DB::raw('(SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) as average'),
                DB::raw('(SELECT COUNT(a.remarks) FROM qualification_enrollee_assessor_grades a
                        JOIN qualification_enrollee_assessor b
                        ON a.qual_enrollee_assessor_id = b.id
                        WHERE b.qual_enrollee_id = qualification_enrollee.id
                        and a.remarks = "Not Yet Competent" ) as assessor_remarks'),
                 DB::raw('(SELECT COUNT(a.remarks) FROM qualification_enrollee_assessor_grades a
                        JOIN qualification_enrollee_assessor b
                        ON a.qual_enrollee_assessor_id = b.id
                        WHERE b.qual_enrollee_id = qualification_enrollee.id
                        and a.remarks = "No Grade" ) as NoGradeCount')
            )
            ->get();

        return DataTables::of($trainerqualificationscheduleenrollee)->make(true);
    }
    public function checkUserExistence($fname, $lname,$mname,$id =null)
    {
       if($id == null) {
        $user = User::where('fname', $fname)
        ->where('lname', $lname)
        ->where('mname', $mname)
        ->first();
       }else{
        $user = User::where('fname', $fname)
        ->where('lname', $lname)
        ->where('mname', $mname)
        ->where('id', '!=',$id)
        ->first();
       }
        return $user !== null;
    }

    public function if_exist($table,$field,$data,$id=null){
        $found = false;
        if($id == null) {
            $quer = DB::table($table)
            ->where($field, $data);
        }else{
            $quer = DB::table($table)
            ->where($field, $data)
            ->where('id', '!=',$id);
        }

        if($quer->count()){ $found = true; }
        return $found;
    }

    public function addNewStudentDetails(Request $request){
        $user_exist = $this->checkUserExistence($request->input('fname'),$request->input('lname'),$request->input('mname'));
        $uli_exist = $this->if_exist('user_profile','uli',$request->input('uli'));
        $email_exist = $this->if_exist('users','email',$request->input('email'));
        if($user_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'User already existed'
            ],422);
        }else if($uli_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'ULI already existed'
            ],422);
        }else if($email_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'Email already existed'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedUser = $request->validate([
                    'fname' => "required|string|max:255|regex:/^[\p{L}\s.'-]+$/u",
                    'mname' => "nullable|string|max:255|regex:/^[\p{L}\s.'-]+$/u",
                    'lname' => "required|string|max:255|regex:/^[\p{L}\s.'-]+$/u",
                    'ext' => 'nullable|string|max:255',
                    'roles_id' => 'required|numeric',
                    'status' => 'required|numeric',
                    'email' => ['required','string','max:255','regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/u','unique:users,email'],
                ]);
                $validatedUser['password'] = Hash::make($request->input('lname'));
                $validatedUser['status'] = 1;
                 $user = User::create($validatedUser);


                $validatedProfile = $request->validate([
                    'uli' => 'required|string',
                    'mobile' => 'required|numeric|min:10',
                    'tel'=> 'nullable|string',
                    'gender'=> 'required|string',
                    'civil_status'=> 'required|string',
                    'nationality'=> 'required|string',
                    'photo'=> 'nullable|string',
                    'birthdate'=> 'required|string',
                    'birth_region'=> 'required|string',
                    'birth_province'=> 'nullable|string',
                    'birth_city'=> 'required|string',
                    'birth_postal'=> 'required|string',
                    'street'=> 'required|string',
                    'barangay'=> 'required|string',
                    'region'=> 'required|string',
                    'province'=> 'nullable|string',
                    'city'=> 'required|string',
                    'postal'=> 'required|string',
                    'full_address'=> 'required|string',
                    'add_region'=> 'required|string',
                    'add_province'=> 'nullable|string',
                    'add_city'=> 'required|string',
                    'add_barangay'=> 'required|string',
                    'guardian_name'=> 'required|string',
                    'guardian_address'=> 'required|string',
                    'educational_att'=> 'required|string',
                    'last_school_att'=> 'nullable|string',
                    'last_school_att_year'=> 'nullable|string',
                    'highschool'=> 'required|string',
                    'high_year_graduated'=> 'required|string',
                    'elementary'=> 'required|string',
                    'elem_year_graduated'=> 'required|string',
                    'classifications'=> 'required|string',
                    'submitted_documents'=> 'required|string',
                    'other_class_desc'=> 'nullable|string',
                    'other_doc_desc'=> 'nullable|string',
                    'doc_tor_desc'=> 'nullable|string',
                    'doc_note_desc'=> 'nullable|string',
                    'remarks'=> 'nullable|string',
                    'ip_ethnicity'=> 'nullable|string',

                ]);
                $validatedProfile['user_id'] = $user->id;

                // Handle photo upload if provided - save as blob
                if ($request->has('photo') && !empty($request->photo)) {
                    // Store the base64 data directly as blob
                    $validatedProfile['photo'] = $request->photo;
                } else {
                    $validatedProfile['photo'] = null;
                }

                $profile = Profile::create($validatedProfile);

                // Save credited subjects if provided
                if($user && $profile){
                    if($request->has('credited_subjects') && is_array($request->credited_subjects) && count($request->credited_subjects) > 0){
                        $creditedSubjects = $request->credited_subjects;
                        $source = $request->input('credit_source', 'Transfer');
                        $remarks = $request->input('credit_remarks');
                        $currentSem = $request->input('credit_semester');
                        $currentSy = $request->input('credit_sy');
                        $processedBy = auth()->id();

                        // Get grades from the credited_subjects_grades array
                        $creditedSubjectsGrades = $request->input('credited_subjects_grades', []);

                        foreach($creditedSubjects as $subjectId){
                            // Get grade from the grades array, otherwise default to 3 (passing)
                            $grade = isset($creditedSubjectsGrades[$subjectId])
                                ? $creditedSubjectsGrades[$subjectId]
                                : ($request->input('credit_grade_' . $subjectId, 3));

                            DB::table('credited_subjects')->insert([
                                'user_id' => $user->id,
                                'subjectID' => $subjectId,
                                'grade' => $grade,
                                'semester' => $currentSem,
                                'sy' => $currentSy,
                                'source' => $source,
                                'remarks' => $remarks,
                                'processed_by' => $processedBy,
                                'status' => 1,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }

                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Successfully Added Student!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function addNewDiplomaDetails(Request $request){

        $diploma_exist = $this->if_exist('diploma','name',$request->input('dipname'));

        if($diploma_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'Diploma already existed'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedDiploma = $request->validate([
                    'description' => 'required|string',
                    'name' => 'required|string',
                    'pqf_level' => 'required|string',
                    'status' => 'required|numeric',
                ]);
                $diploma = Diploma::create($validatedDiploma);

                if($diploma){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Diploma Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function advising(Request $request){
        $selectedSemSy = $this->getSemSyUserlogged2();
        $diploma_exist = false;

        if ($selectedSemSy) {
            $w_semester = optional($selectedSemSy)->w_semester;
            $w_sy = optional($selectedSemSy)->w_sy;

            $quer = DB::table("advising")
                ->where("user_id", "=", $request->input('user_id') )
                ->where("adv_semester", "=", $w_semester )
                ->where("adv_sy", "=", $w_sy )
                ->where("status", "=", 1 )
                ->get();

            if($quer->count()){ $diploma_exist = true; }
        }

        if($diploma_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'Student already advised!'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedDiploma = $request->validate([
                    'user_id' => 'required|numeric',
                    'diplomaID' => 'required|numeric',
                    'adv_year_level' => 'required|string',
                    'status' => 'required|numeric',
                ]);

                $validatedDiploma['adv_semester'] = $w_semester;
                $validatedDiploma['adv_sy'] = $w_sy;

                $diploma = Advising::create($validatedDiploma);

                if($diploma){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Student Successfully Advised!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function addNewDiplomaCurriculum(Request $request){

        $diploma_exist = false;
        $quer = DB::table("diploma_curriculum")
            ->where("diplomaID", "=", $request->input('diplomaID') )
            ->where("date_approved", "=", $request->input('date_approved') )
            ->get();
        $quer2 = DB::table("diploma_curriculum")
            ->where("diplomaID", "=", $request->input('diplomaID') )
            ->where("pqf_level", "=", $request->input('pqf_level') )
            ->get();

        if( $quer->count() ){
            $diploma_exist = true;
            $message = "Curriculum with the same date approved already exist!";
        }else if( $quer2->count() ){
            $diploma_exist = true;
            $message = "Curriculum with the same pqf level already exist!";
        }

        if($diploma_exist){
            return response()->json([
                'status' => 'failed',
                'message' => $message
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedDiploma = $request->validate([
                    'diplomaID' => 'required|numeric',
                    'date_approved' => 'required|string',
                    'sy_first_implemented' => 'required|string',
                    'pqf_level' => 'required|string',
                    'status' => 'required|numeric',
                ]);
                $diploma = DiplomaCurriculum::create($validatedDiploma);

                if($diploma){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Diploma Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }
    public function setSemesterSy(Request $request){

        $diploma_exist = false;
        $currentUser = auth()->user()->id;

        $quer = DB::table("working_sem_sy")
            ->where("user_id", $currentUser )
            ->get();

        if( $quer->count() > 0 ){
               try {
                    DB::beginTransaction();

                    $validatedWorkingSem = $request->validate([
                        'w_semester' => 'required|string',
                        'w_sy' => 'required|string',
                        'status' => 'required|string',
                    ]);

                    $setSemSy_update = WorkingSemSy::where('user_id', $currentUser)
                                        ->update($validatedWorkingSem);

                    if($setSemSy_update){
                        DB::commit();
                        return response()->json(['status'=> 'success', 'message' => 'Semester and SY Successfully Set!'], 200);
                    }
                } catch (\Exception $e) {
                    return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                    DB::rollback();
                }
        }else {
               try {
                   DB::beginTransaction();
                   $currentUser = auth()->user()->id;
                   $request['user_id'] = $currentUser;
                   $validatedWorkingSem = $request->validate([
                        'w_semester' => 'required|string',
                        'w_sy' => 'required|string',
                        'status' => 'required|string',
                        'user_id' => 'required|numeric'
                    ]);


                   $semesterSY = WorkingSemSy::create($validatedWorkingSem);

                   if($semesterSY){
                       DB::commit();
                       return response()->json(['status'=> 'success', 'message' => 'Semester and SY Successfully Set!'], 200);
                   }
               } catch (\Exception $e) {
                   return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                   DB::rollback();
               }
           }
    }
    public function addNewDiplomaCurriculumSubject(Request $request){

     $diploma_exist = false;
     $quer = DB::table("curriculum_subjects")
         ->where("diplomaCurriculumID", "=", $request->input('diplomaCurriculumID') )
         ->where("subjectID", "=", $request->input('subjectID') )
         ->where("status", "=", 1 )
         ->get();


     if($quer->count()){ $diploma_exist = true; }

        if($diploma_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'Diploma Subject already exist!'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedDiploma = $request->validate([
                    'diplomaCurriculumID' => 'required|numeric',
                    'subjectID' => 'required|numeric',
                    'semester' => 'required|string',
                    'year_level' => 'required|string',
                    'sub_category' => 'required|string',
                    'status' => 'required|numeric',
                ]);
                $diploma = CurriculumSubjects::create($validatedDiploma);

                if($diploma){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Subject Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function addNewDiplomaCurriculumSubjectOffering(Request $request){

        $diploma_exist = false;
        $quer = DB::table("curriculum_subject_offering")
            ->where("diplomaCurriculumID", "=", $request->input('diplomaCurriculumID') )
            ->where("subjectID", "=", $request->input('subjectID') )
            ->where("trainerID", "=", $request->input('trainerID') )
            ->where("semester", "=", $request->input('semester') )
            ->where("sy", "=", $request->input('sy') )
            ->where("section", "=", $request->input('section') )
            ->where("status", "=", 1 )
            ->get();


        if($quer->count()){ $diploma_exist = true; }

           if($diploma_exist){
               return response()->json([
                   'status' => 'failed',
                   'message' => 'Subject Offering already exist!'
               ],422);
           }else {
               try {
                   DB::beginTransaction();
                   $validatedDiploma = $request->validate([
                       'diplomaCurriculumID' => 'required|numeric',
                       'subjectID' => 'required|numeric',
                       'trainerID' => 'required|numeric',
                       'semester' => 'required|string',
                       'sy' => 'required|string',
                       'section' => 'required|string',
                       'status' => 'required|numeric',
                   ]);
                   $diploma = SubjectOffering::create($validatedDiploma);

                   if($diploma){
                       DB::commit();
                       return response()->json(['status'=> 'success', 'message' => 'Subject Successfully Added!'], 200);
                   }
               } catch (\Exception $e) {
                   return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                   DB::rollback();
               }
           }
       }

    public function addNewCompetencyDetails(Request $request){

        $quer = DB::table('qualification_competencies')
            ->where('qual_id', $request->input('qual_id'))
            ->where('comp_category', $request->input('comp_category'))
            ->where('comp_desc', $request->input('comp_desc'))
            ->where('comp_status', 1)
            ->get();

        if($quer->count() > 0){
            return response()->json([
                'status' => 'failed',
                'message' => 'Competency already exist!'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedCompetency = $request->validate([
                    'qual_id' => 'required',
                    'comp_category' => 'required|string',
                    'comp_desc' => 'required|string',
                    'comp_status' => 'required|numeric',
                ]);
                $competency = QualificationCompetency::create($validatedCompetency);

                if($competency){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Competency Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function addNewSubjectDetails(Request $request){

        $subject_exist = $this->if_exist('subjects','subj_code',$request->input('subj_code'));

        if($subject_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'Subject Code already exist!'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedSubject = $request->validate([
                    'subj_code' => 'required|string',
                    'subj_description' => 'required|string',
                    'units' => 'required|numeric',
                    'lec_units' => 'required|numeric',
                    'lab_units' => 'required|numeric',
                    'credit' => 'nullable|numeric',
                    'prerequisites' => 'nullable|array',
                    'prerequisites.*' => 'numeric|exists:subjects,id',
                    'custom_prerequisite' => 'nullable|string|max:1000',
                ],[
                    'subj_code.required' => 'The subject code is required.',
                    'subj_description.required' => 'The subject description is required.',
                    'lec_units.max' => 'The lecture units must not exceed 15.',
                    'lec_units.gte' => 'The lecture units must not below 1.',
                    'lab_units.max' => 'The laboratory units must not exceed 15.',
                    'lab_units.gte' => 'The laboratory units must not below 1.',
                    'units.not_in' => 'The Total units must not below 1.',
                    'prerequisites.*.exists' => 'One or more selected prerequisites do not exist.',
                ]);

                // Extract prerequisites from validated data
                $prerequisites = $validatedSubject['prerequisites'] ?? [];
                unset($validatedSubject['prerequisites']);

                $subject = Subjects::create($validatedSubject);

                if($subject){
                    // Attach prerequisites
                    if (!empty($prerequisites)) {
                        $subject->prerequisites()->attach($prerequisites);
                    }
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Subject Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                DB::rollback();
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::beginTransaction();
                $validatedSubject = $request->validate([
                    'advisingID' => 'required|numeric',
                    'subjectOfferingID' => 'required|numeric',
                    'grade' => 'required|numeric',
                    'status' => 'required|numeric'
                ]);
                $subject = AdvisingEnrolledSubjects::create($validatedSubject);

                if($subject){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Subject Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function addNewQualificationDetails(Request $request){

        $qualification_exist = $this->if_exist('qualification','qual_description',$request->input('qual_description'));

        if($qualification_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'Qualification already exist!'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedQualification = $request->validate([
                    'qual_description' => 'required|string',
                    'qual_code' => 'required|string',
                    'nc_type' => 'required|string',
                    'nominal_hours' => 'required|integer',
                    'actual_hours' => 'required|integer'
                ]);
                $qualification = Qualification::create($validatedQualification);

                if($qualification){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Qualification Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function addNewTrainerDetails(Request $request){

            try {
                DB::beginTransaction();
                $validatedTrainer = $request->validate([
                    'fname' => ['required', 'string'],
                    'mname' => 'string|nullable',
                    'lname' => 'required|string',
                    'password' => 'required|string',
                    'roles_id' => 'required|numeric',
                    'email' => ['required','string','max:255','regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/u','unique:users,email'],
                ],
                [
                    'fname.required' => "First name is required.",
                    'fname.string' => "The first name must be a string.",
                    'mname.string' => "The middle name must be a string.",
                    'lname.required' => "Last name is required.",
                    'lname.string' => "The last name must be a string.",
                    'password.required' => "The password is required.",
                    'password.string' => "The password must be a string.",
                    'email.required' => "The email is required.",
                    'email.email' => "Invalid email format.",
                    'email.unique' => "This email is already taken.",
                ]
                );
                $validatedTrainer['password'] = Hash::make($validatedTrainer['lname']);
                $trainer = User::create($validatedTrainer);

                if($trainer){
                    // Create profile for the trainer with default values
                    $profile = Profile::create([
                        'user_id' => $trainer->id,
                        'uli' => 'N/A',
                        'mobile' => '0000000000',
                        'gender' => 'N/A',
                        'civil_status' => 'N/A',
                        'nationality' => 'Filipino',
                        'birthdate' => '1990-01-01',
                        'birth_region' => 'N/A',
                        'birth_province' => 'N/A',
                        'birth_city' => 'N/A',
                        'birth_postal' => 'N/A',
                        'street' => 'N/A',
                        'region' => 'N/A',
                        'province' => 'N/A',
                        'city' => 'N/A',
                        'barangay' => 'N/A',
                        'postal' => 'N/A',
                        'add_region' => 'N/A',
                        'add_province' => 'N/A',
                        'add_city' => 'N/A',
                        'add_barangay' => 'N/A',
                        'full_address' => 'N/A',
                        'guardian_name' => 'N/A',
                        'guardian_address' => 'N/A',
                        'educational_att' => 'N/A',
                        'elementary' => 'N/A',
                        'elem_year_graduated' => 1990,
                        'highschool' => 'N/A',
                        'high_year_graduated' => 1990,
                    ]);

                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Trainer Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                DB::rollback();
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            }

    }

    public function addNewAssessorDetails(Request $request){

        $trainer_exist = $this->if_exist('users','fname',$request->input('fname'));

        if($trainer_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'Assessor already exist!'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedAssessor = $request->validate([
                    'fname' => 'required|string',
                    'lname' => 'required|string',
                    'password' => 'required|string',
                    'roles_id' => 'required|numeric',
                    'email' => ['required','string','max:255','regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/u','unique:users,email'],
                ],
                [
                    'fname.required' => 'The first name is required.',
                    'fname.string' => 'The first name must be a string.',
                    'lname.required' => 'The last name is required.',
                    'lname.string' => 'The last name must be a string.',
                    'password.required' => 'The password is required.',
                    'password.string' => 'The password must be a string.',
                    'email.required' => 'The email is required.',
                    'email.email' => 'Invalid email format.',
                    'email.unique' => 'This email is already taken.',
                ]
                );
                $validatedAssessor['password'] = Hash::make($validatedAssessor['lname']);
                $validatedAssessor['roles_id'] = 6;
                $validatedAssessor['mname'] = $request->input('mname');
                $assessor = User::create($validatedAssessor);

                if($assessor){
                    // Create profile for the assessor with default values
                    $profile = Profile::create([
                        'user_id' => $assessor->id,
                        'uli' => 'N/A',
                        'mobile' => '0000000000',
                        'gender' => 'N/A',
                        'civil_status' => 'N/A',
                        'nationality' => 'Filipino',
                        'birthdate' => '1990-01-01',
                        'birth_region' => 'N/A',
                        'birth_province' => 'N/A',
                        'birth_city' => 'N/A',
                        'birth_postal' => 'N/A',
                        'street' => 'N/A',
                        'region' => 'N/A',
                        'province' => 'N/A',
                        'city' => 'N/A',
                        'barangay' => 'N/A',
                        'postal' => 'N/A',
                        'add_region' => 'N/A',
                        'add_province' => 'N/A',
                        'add_city' => 'N/A',
                        'add_barangay' => 'N/A',
                        'full_address' => 'N/A',
                        'guardian_name' => 'N/A',
                        'guardian_address' => 'N/A',
                        'educational_att' => 'N/A',
                        'elementary' => 'N/A',
                        'elem_year_graduated' => 1990,
                        'highschool' => 'N/A',
                        'high_year_graduated' => 1990,
                    ]);
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Assessor Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function addNewUserDetails(Request $request){

        try {
            DB::beginTransaction();
            $validatedUser = $request->validate([
                'fname' => ['required', 'string'],
                'mname' => 'string|nullable',
                'lname' => 'required|string',
                'roles_id' => 'required|numeric',
                'email' => ['required','string','max:255','regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/u','unique:users,email'],
            ],
            [
                'fname.required' => "First name is required.",
                'fname.string' => "The first name must be a string.",
                'mname.string' => "The middle name must be a string.",
                'lname.required' => "Last name is required.",
                'lname.string' => "The last name must be a string.",
                'roles_id.required' => "The role is required.",
                'roles_id.numeric' => "The role must be a number.",
                'email.required' => "The email is required.",
                'email.email' => "Invalid email format.",
                'email.unique' => "This email is already taken.",
            ]
            );
            $validatedUser['password'] = Hash::make($validatedUser['lname']);
            $user = User::create($validatedUser);

            if($user){
                // Create profile for the user with default values
                $profile = Profile::create([
                    'user_id' => $user->id,
                    'uli' => 'N/A',
                    'mobile' => '0000000000',
                    'gender' => 'N/A',
                    'civil_status' => 'N/A',
                    'nationality' => 'Filipino',
                    'birthdate' => '1990-01-01',
                    'birth_region' => 'N/A',
                    'birth_province' => 'N/A',
                    'birth_city' => 'N/A',
                    'birth_postal' => 'N/A',
                    'street' => 'N/A',
                    'region' => 'N/A',
                    'province' => 'N/A',
                    'city' => 'N/A',
                    'barangay' => 'N/A',
                    'postal' => 'N/A',
                    'add_region' => 'N/A',
                    'add_province' => 'N/A',
                    'add_city' => 'N/A',
                    'add_barangay' => 'N/A',
                    'full_address' => 'N/A',
                    'guardian_name' => 'N/A',
                    'guardian_address' => 'N/A',
                    'educational_att' => 'N/A',
                    'elementary' => 'N/A',
                    'elem_year_graduated' => 1990,
                    'highschool' => 'N/A',
                    'high_year_graduated' => 1990,
                ]);

                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'User Successfully Added!'], 200);
            }
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
        }

    }


    public function addNewEnrollee(Request $request){

        $quer = DB::table('qualification_enrollee')
            ->where('trainer_qualID', $request->input('trainer_qualID'))
            ->where('user_id', $request->input('user_id'))
            ->where('qe_status', 1)
            ->get();

        if( $quer->count() > 0 ){
            return response()->json(['status' => 'failed', 'message' => 'Enrollee already exist!'],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedEnrollee = $request->validate([
                    'trainer_qualID' => 'required',
                    'user_id' => 'required',
                    'qe_status' => 'required',
                    'scholarship' => 'required',
                ]);
                $newEnrollee = Enrollee::create($validatedEnrollee);
                $insertedId = $newEnrollee->id;

                $quer2 = DB::table('trainer_qualifications')
                    ->join('qualification_competencies', 'qualification_competencies.qual_ID', '=', 'trainer_qualifications.qualificationID')
                    ->where('trainer_qualifications.id', $request->input('trainer_qualID'))
                    ->where('trainer_qualifications.tq_status', 1)
                    ->get();

                if($quer2->isEmpty()){
                    // If there are no competencies, rollback and return an error response
                    DB::rollback();
                    return response()->json(['status' => 'failed', 'message' => 'Qualification has no competencies yet!'], 422);
                }

                $proceed = true;

                    foreach ($quer2 as $row) {

                        $query = DB::table('enrollee_grade')->insert(
                            [
                                'qual_comp_id'=>$row->id,
                                'qual_enrollee_id'=>$insertedId,
                                'grades'=> 0.00,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        if(!$query){
                            $proceed = false;
                            break;
                        }
                    }


                if($newEnrollee && $proceed==true){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Student Successfully Enrolled!'], 200);
                }else{
                    return response()->json(['status'=> 'failed', 'message' => 'Qualification has no competencies yet!'], 200);
                }

            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function assignAssessor(Request $request){

        try {
            DB::beginTransaction();
            $validatedEnrollee = $request->validate([
                'assessor_id' => 'required',
                'qual_enrollee_id' => 'required',
                'qual_enrollee_status' => 'required'
            ]);
            $newEnrollee = Enrollee_Assessor::create($validatedEnrollee);
            $insertedId = $newEnrollee->id;

            $result = DB::table('qualification_competencies as a')
                ->join('trainer_qualifications as b', 'a.qual_id', '=', 'b.qualificationID')
                ->join('qualification_enrollee as c', 'b.id', '=', 'c.trainer_qualID')
                ->where('c.id', $request->input('qual_enrollee_id'))
                ->select('a.id as qual_comp_id', 'a.comp_category', 'a.comp_desc')
                ->get();

                if($result->isEmpty()){
                    // If there are no competencies, rollback and return an error response
                    DB::rollback();
                    return response()->json(['status' => 'failed', 'message' => 'Qualification has no competencies yet!'], 422);
                }

                $proceed = true;

                    foreach ($result as $row) {

                        $query = DB::table('qualification_enrollee_assessor_grades')->insert(
                            [
                                'qual_comp_id'=>$row->qual_comp_id,
                                'qual_enrollee_assessor_id'=>$insertedId,
                                'remarks'=> "No Grade",
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        if(!$query){
                            $proceed = false;
                            break;
                        }
                    }

            if($result && $proceed==true){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Assessor Successfully Assigned!'], 200);
            }

        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }

    }

    public function saveAssignAssessor(Request $request){
        $user = Enrollee_Assessor::find($request->input('id'));
        try {
            DB::beginTransaction();
            $validatedEnrollee = $request->validate([
                'assessor_id' => 'required'
            ]);

            // Check if there are no changes made to assessor_id
            if ($user->assessor_id == $validatedEnrollee['assessor_id']) {
                // No changes made
                return response()->json(['status' => 'success', 'message' => 'No changes made to Assessor.'], 200);
            }
            $user_update = $user->update($validatedEnrollee);

            if($user_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Assessor Successfully Updated!'], 200);
            }

        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }

    }

    public function addNewTrainerQualificationDetails(Request $request){

        $quer = DB::table('trainer_qualifications')

            ->where('trainerID', $request->input('trainerID'))
            ->where('qualificationID', $request->input('qualificationID'))
            ->where('tq_type', $request->input('tq_type'))
            ->where('tq_status', 1)
            ->first();

        if($quer){
            return response()->json([
                'status' => 'failed',
                'message' => 'Trainer Qualification already exist! '
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedTrainerQualification = $request->validate([
                    'trainerID' => 'required',
                    'qualificationID' => 'required',
                    'tq_status' => 'required',
                    'tq_type' => 'required',
                    'date_started' => 'required',
                    'date_finished' => 'required|date|after_or_equal:date_started|date|before_or_equal:+' . now()->subDays(30)->format('Y-m-d'),
                    'date_assessment' => 'required|date|after_or_equal:date_finished|date|before_or_equal:+' . now()->subDays(5)->format('Y-m-d'),
                    'area_conducted' => 'required|string',
                    'sy' => 'required',
                    'learning_delivery' => 'required|string',
                ],[
                    'qualificationID.required' => 'The qualification ID is required.',
                    'date_started.required' => 'The date started is required.',
                    'date_finished.required' => 'The date finished is required.',
                    'date_finished.date' => 'The date finished field must be a valid date.',
                    'date_finished.after_or_equal' => 'The date finished must be after or equal to the date started.',
                    'date_finished.before_or_equal' => 'The date finished must be before or equal to ' . now()->subDays(30)->format('Y-m-d'),
                    'date_assessment.required' => 'The date assessment is required.',
                    'area_conducted.required' => 'The area conducted is required.',
                    'area_conducted.string' => 'The area conducted must be a string.',
                    'sy.required' => 'The school year is required.',
                    'learning_delivery.required' => 'The learning delivery is required.',
                ]);
                $trainerQualification = TrainerQualification::create($validatedTrainerQualification);

                if($trainerQualification){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Trainer Qualification Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                DB::rollback();
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            }
        }
    }

    public function addNewTrainerNTTCDetails(Request $request){

        $quer = DB::table('trainer_assessor_nttc')
            ->where('trainer_assessor_ID', $request->input('trainer_assessor_ID'))
            ->where('qualificationID', $request->input('qualificationID'))
            ->where('owner_type', $request->input('owner_type'))
            ->where('level', $request->input('level'))
            ->where('ta_status', 1)
            ->get();

        if( $quer->count() > 0 ){
            return response()->json([
                'status' => 'failed',
                'message' => 'Trainer Qualification NTTC already exist!'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedTrainerQualification = $request->validate([
                    'trainer_assessor_ID' => 'required',
                    'qualificationID' => 'required',
                    'ta_status' => 'required',
                    'owner_type' => 'required',
                    'issued_on' => 'required|date',
                    'valid_until' => 'required|date|after_or_equal:issued_on',
                    'certificate_no' => 'required|string',
                    'level' => 'required'
                ],[
                    'qualificationID.required' => 'The qualification ID is required.',
                    'issued_on.required' => 'The date started is required.',
                    'valid_until.required' => 'The valid until date is required.',
                    'valid_until.date' => 'The valid until date field must be a valid date.',
                    'valid_until.after_or_equal' => 'The valid until date must be after or equal to the date started.',
                    'valid_until.before_or_equal' => 'The valid until date finished must be before or equal to ' . now()->subDays(30)->format('Y-m-d'),
                    'owner_type.required' => 'The owner type field is required.',
                    'certificate_no.required' => 'The certificate no. is required.'
                ]);
                $trainerQualification = TrainerNTTC::create($validatedTrainerQualification);

                if($trainerQualification){
                    DB::commit();
                    $U_type = ($request->input('owner_type') == "Trainer")? "Trainer" : "Assessor" ;
                    return response()->json(['status'=> 'success', 'message' => $U_type.' NTTC Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function addNewTrainerTMCQualificationDetails(Request $request){

        $quer1 = DB::table('trainer_assessor_tmc')
            ->where('certificate_no', $request->input('certificate_no'))
            ->get();

        $quer2 = DB::table('trainer_assessor_tmc')
            ->where('trainer_assessor_tmcID', $request->input('trainer_assessor_tmcID'))
            ->where('level', $request->input('level'))
            ->where('owner_type', "Trainer")
            ->get();

        if( $quer1->count() > 0 ){
            return response()->json([
                'status' => 'failed',
                'message' => 'Certification # was already assigned to a trainer!'
            ],422);
        }else {
            try {
                DB::beginTransaction();

                $validatedTrainerTMCQualification = $request->validate([
                    'trainer_assessor_tmcID' => 'required',
                    'owner_type' => 'required',
                    'issued_on' => 'required|date',
                    'valid_until' => 'required|date',
                    'certificate_no' => 'required',
                    'level' => 'required',
                    'ta_status' => 'required'

                ], [
                    'owner_type.required' => 'The owner type is required.',
                    'issued_on.required' => 'The issued on date is required.',
                    'issued_on.date' => 'The issued on field must be a valid date.',
                    'valid_until.required' => 'The valid until date is required.',
                    'valid_until.date' => 'The valid until field must be a valid date.',
                    'certificate_no.required' => 'The certificate number is required.',
                    'level.required' => 'The level is required.',
                ]);


                if( $quer2->count() > 0 ){
                    return response()->json(['status' => 'failed','message' => 'TM Level '.$request->input('level').' already exist on this trainer'],430);
                }

                $trainerTMCQualification = TrainerTMC::create($validatedTrainerTMCQualification);

                if($trainerTMCQualification){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'TMC Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function addNewAssessorQualificationDetails(Request $request){

        $quer = DB::table('assess_qualifications')
            ->where('assessorID', $request->input('assessorID'))
            ->where('qualificationID', $request->input('qualificationID'))
            ->where('aq_status', 1)
            ->get();

        if( $quer->count() > 0 ){
            return response()->json([
                'status' => 'failed',
                'message' => 'Assessor Qualification already exist!'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedAssessorQualification = $request->validate([
                    'assessorID' => 'required',
                    'qualificationID' => 'required',
                    'aq_status' => 'required',
                    'date_accreditation' => 'required',
                    'date_expiry' => 'required',
                    'accreditation_number' => 'required'
                ]);
                $assessorQualification = AssessorQualification::create($validatedAssessorQualification);

                if($assessorQualification){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Assessor Qualification Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function addNewTrainerQualScheduleDetails(Request $request){

            try {
                DB::beginTransaction();
                $validatedTrainerQualSchedule = $request->validate([
                    'trainerID' => 'required',
                    'qualificationID' => 'required',
                    'tq_status' => 'required',
                    'tq_type' => 'required',
                    'date_started' => 'required|date',
                    'date_finished' => 'required|date|after_or_equal:date_started',
                    'date_assessment' => 'required|date',
                    'area_conducted' => 'required|string',
                    'learning_delivery' => 'required|string',
                    'category' => 'required|string',
                    'COCorComplete' => 'required|string',
                    'COCdetails' => '',
                    'sy' => 'required'
                ],
                [
                    'date_started.required' => 'The date started is required.',
                    'date_finished.required' => 'The date finished is required.',
                    'date_assessment.required' => 'The date assessment is required.',
                    'date_finished.after_or_equal' => 'The date finished must be equal to or later than the date started.',
                    'date_finished.after_or_equal' => 'The date finished must be at least 10 days later than the date started.',
                    'date_assessment.after_or_equal' => 'The date assessment must be at least 5 days later than the date finished.',
                    'area_conducted.required' => 'The area conducted is required.',
                    'area_conducted.string' => 'The area conducted must be a string.',
                    'sy.required' => 'The school year is required.',
                ]
                );
                $trainerQualSchedule = TrainerQualification::create($validatedTrainerQualSchedule);

                if($trainerQualSchedule){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Trainer Qualification Schedule Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }

    }

    public function sendEmail($email,$data){
       if(Mail::to($email)->queue(new Mailer($data))){
            return true;
       }
    }

    public function editStudentDetails(Request $request){
        $user = User::find($request->input('id'));
        $user_exist = $this->checkUserExistence($request->input('fname'),$request->input('lname'),$request->input('mname'),$request->input('id'));

        $email_exist = $this->if_exist('users','email',$request->input('email'),$request->input('id'));
        if($user_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'User already existed'
            ],422);
        }else if($email_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'Email already existed'
            ],422);
        }else if(!$user){
            return response()->json([
                'status' => 'failed',
                'message' => 'User not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();

                $validatedUser = $request->validate([
                   'fname' => "required|string|max:255|regex:/^[\p{L}\s.'-]+$/u",
                    'mname' => "nullable|string|max:255|regex:/^[\p{L}\s.'-]+$/u",
                    'lname' => "required|string|max:255|regex:/^[\p{L}\s.'-]+$/u",
                    'ext' => 'nullable|string|max:255',
                    'email' => ['required','string','max:255','regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/u','unique:users,email,' . $user->id],
                ]);
                $user_update = $user->update($validatedUser);
                $address = $request->input('street').", ".$request->input('add_barangay').", ".$request->input('add_city').", ".$request->input('add_province').", ".$request->input('add_region').", ".$request->input('postal');


                $validatedProfile = $request->validate([
                    'uli' => 'required|string|unique:users,email,' . $user->id,
                    'mobile' => 'required|numeric|min:10',
                    'tel'=> 'nullable|string',
                    'gender'=> 'required|string',
                    'civil_status'=> 'required|string',
                    'nationality'=> 'required|string',
                    'photo'=> 'nullable|string',
                    'birthdate'=> 'required|string',
                    'birth_region'=> 'required|string',
                    'birth_province'=> 'nullable|string',
                    'birth_city'=> 'required|string',
                    'birth_postal'=> 'required|string',
                    'street'=> 'required|string',
                    'barangay'=> 'required|string',
                    'region'=> 'required|string',
                    'province'=> 'nullable|string',
                    'city'=> 'required|string',
                    'postal'=> 'required|string',
                    'add_region'=> 'required|string',
                    'add_province'=> 'nullable|string',
                    'add_city'=> 'required|string',
                    'add_barangay'=> 'required|string',
                    'guardian_name'=> 'required|string',
                    'guardian_address'=> 'required|string',
                    'educational_att'=> 'required|string',
                    'last_school_att'=> 'nullable|string',
                    'last_school_att_year'=> 'nullable|string',
                    'highschool'=> 'required|string',
                    'high_year_graduated'=> 'required|string',
                    'elementary'=> 'required|string',
                    'elem_year_graduated'=> 'required|string',
                    'classifications'=> 'required|string',
                    'submitted_documents'=> 'required|string',
                    'other_class_desc'=> 'nullable|string',
                    'other_doc_desc'=> 'nullable|string',
                    'doc_tor_desc'=> 'nullable|string',
                    'doc_note_desc'=> 'nullable|string',
                    'remarks'=> 'nullable|string',
                    'ip_ethnicity'=> 'nullable|string',

                ]);

                $validatedProfile['address'] = $address;

                // Handle photo upload - only update if new photo provided
                if ($request->has('photo') && !empty($request->photo)) {
                    $validatedProfile['photo'] = $request->photo;
                } else {
                    // Remove photo from update array to keep existing photo
                    unset($validatedProfile['photo']);
                }

                $profile =  $user->profile;

                $profile->update($validatedProfile);

                if($user_update && $profile){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Successfully Updated Student!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);

                DB::rollback();

            }
        }
    }

    public function updateStatus(Request $request,$id,$status){
        $s = 1;
        if ($status == 1) {
            $s = 0;
        }

        $user = $request->user()->find($id);
        if (!$user) {
            return response()->json(['status'=> 'failed', 'message' => 'User not found '.$id], 404);
        }

        $user->status = $s;
        if ($user->save()) {
            return response()->json(['status'=> 'success', 'message' => 'Status updated successfully'], 200);
        } else {
            return response()->json(['status'=> 'failed','message' => 'Failed to update status'], 500);
        }
    }

    public function resetStudentPassword(Request $request){
        try {
            $request->validate([
                'student_id' => 'required|numeric',
                'new_password' => 'required|string'
            ]);

            $user = User::find($request->student_id);

            if (!$user) {
                return response()->json(['status'=> 'failed', 'message' => 'Student not found'], 404);
            }

            // Reset password to last name
            $user->password = Hash::make($request->new_password);
            $user->save();

            return response()->json(['status'=> 'success', 'message' => 'Password reset successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' => $e->getMessage()], 422);
        }
    }
    public function resetUserPassword(Request $request){
        try {
            $request->validate([
                'user_id' => 'required|numeric',
                'new_password' => 'required|string'
            ]);

            $user = User::find($request->user_id);

            if (!$user) {
                return response()->json(['status'=> 'failed', 'message' => 'User not found'], 404);
            }

            // Reset password to last name
            $user->password = Hash::make($request->new_password);
            $user->save();

            return response()->json(['status'=> 'success', 'message' => 'Password reset successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' => $e->getMessage()], 422);
        }
    }

    public function inputGrade(Request $request){
        $jsonData = $request->getContent();
        $data = json_decode($jsonData, true);
        $allEnrollmentID =[];
        $allGrades = [];

        if (isset($data['allEnrollmentID'])) {
            $allEnrollmentID = $data['allEnrollmentID'];
        }

        if (isset($data['allGrades'])) {
            $allGrades = $data['allGrades'];
        }

        $naayError = false;

        for($a=0; $a < sizeof($allEnrollmentID)-1; $a++ ){
            DB::beginTransaction();
            $enrolleegrade = Enrollee_Grade::find($allEnrollmentID[$a]);
            if(!$enrolleegrade){
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Enrollee ID not found! '.$a
                ],404);
            }else {
                try {
                    $inputGrade = Enrollee_Grade::where('id', $allEnrollmentID[$a])->update( ['grades'=>$allGrades[$a]] );
                    DB::commit();
                } catch (\Exception $e) {
                    $naayError = true;
                    break;
                }
            }
        }

        if($naayError==false){
            return response()->json(['status'=> 'success', 'message' => 'Grades Successfully Saved!'], 200);

        }else{
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }

    }

    public function inputGradeAssessor(Request $request){
        try {
            $jsonData = $request->getContent();
            $data = json_decode($jsonData, true);
            $allEnrollmentID = [];
            $allGrades =[];

            if (isset($data['allEnrollmentID'])) {
                $allEnrollmentID = $data['allEnrollmentID'];
            }

            if (isset($data['allGrades'])) {
                $allGrades = $data['allGrades'];
            }

            // Validate input
            if (empty($allEnrollmentID) || empty($allGrades)) {
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Invalid input data'
                ], 422);
            }

            DB::beginTransaction();
            $naayError = false;
            $errorMessage = '';

            for($a=0; $a < sizeof($allEnrollmentID)-1; $a++ ){
                if (empty($allEnrollmentID[$a])) {
                    continue; // Skip empty IDs
                }

                $enrolleegrade = Enrollee_Assessor_Grade::find($allEnrollmentID[$a]);
                if(!$enrolleegrade){
                    $naayError = true;
                    $errorMessage = 'Enrollee ID not found at index '.$a;
                    break;
                }

                try {
                    $inputGrade = Enrollee_Assessor_Grade::where('id', $allEnrollmentID[$a])->update( ['remarks'=>$allGrades[$a]] );
                    if(!$inputGrade){
                        $naayError = true;
                        $errorMessage = 'Failed to update grade at index '.$a;
                        break;
                    }
                } catch (\Exception $e) {
                    $naayError = true;
                    $errorMessage = $e->getMessage();
                    break;
                }
            }

            if($naayError == false){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Grades Successfully Saved!'], 200);
            } else {
                DB::rollback();
                return response()->json(['status'=> 'failed', 'message' => $errorMessage], 422);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'failed',
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function saveChangesDiplomaDetails(Request $request){
        $diploma = Diploma::find($request->input('id'));
        if(!$diploma){
            return response()->json([
                'status' => 'failed',
                'message' => 'Diploma not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();

                $validatedDiploma = $request->validate([
                    'name' => 'required|string',
                    'description' => 'required|string',
                    'pqf_level' => 'required|string',
                ]);
                $diploma_update = $diploma->update($validatedDiploma);

                if($diploma_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Diploma Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);

                DB::rollback();

            }
        }
    }

    public function saveChangesDiplomaCurriculumDetails(Request $request){
        $diploma = DiplomaCurriculum::find($request->input('id'));
        if(!$diploma){
            return response()->json([
                'status' => 'failed',
                'message' => 'Diploma Curriculum not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();

                $validatedDiploma = $request->validate([
                    'date_approved' => 'required|string',
                    'sy_first_implemented' => 'required|string',
                    'pqf_level' => 'required|string',
                ]);
                $diploma_update = $diploma->update($validatedDiploma);

                if($diploma_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Diploma Curriculum Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);

                DB::rollback();

            }
        }
    }

    public function saveChangesDiplomaCurriculumSubjectDetails(Request $request){
        $diploma = CurriculumSubjects::find($request->input('id'));
        if(!$diploma){
            return response()->json([
                'status' => 'failed',
                'message' => 'Curriculum Subject not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();

                $validatedDiploma = $request->validate([
                    'subjectID' => 'required|numeric',
                    'sub_category' => 'required|string',
                    'semester' => 'required|string',
                    'year_level' => 'required|string',
                ]);

                $diploma_update = $diploma->update($validatedDiploma);

                if($diploma_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Curriculum Subject Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);

                DB::rollback();

            }
        }
    }

    public function saveChangesDiplomaCurriculumSubjectOfferingDetails(Request $request){

        $diploma = SubjectOffering::find($request->input('id'));

        if (!$diploma) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Subject Offering not found!'
            ], 404);
        } else {
            try {
                DB::beginTransaction();

                // Validate the incoming request data
                $validatedDiploma = $request->validate([
                    'subjectID' => 'required|numeric',
                    'trainerID' => 'required|numeric',
                    'semester' => 'required|string',
                    'sy' => 'required|string',
                    'section' => 'required|string',
                ]);

                // Check if the updated data already exists
                $existingDiploma = SubjectOffering::where('subjectID', $validatedDiploma['subjectID'])
                    ->where('trainerID', $validatedDiploma['trainerID'])
                    ->where('semester', $validatedDiploma['semester'])
                    ->where('sy', $validatedDiploma['sy'])
                    ->where('section', $validatedDiploma['section'])
                    ->where('id', '!=', $diploma->id) // Exclude the current record being updated
                    ->first();

                if ($existingDiploma) {
                    // Data already exists, return an appropriate response
                    return response()->json([
                        'status' => 'failed',
                        'message' => 'The updated data already exists!'
                    ], 422);
                }

                // Check if any changes were made
                //if ($diploma->isDirty($validatedDiploma)) {
                    // Changes were made, update the diploma
                    $diploma_update = $diploma->update($validatedDiploma);

                    if ($diploma_update) {
                        DB::commit();
                        return response()->json(['status' => 'success', 'message' => 'Subject Offering Successfully Updated!'], 200);
                    }
                //} else {
                    // No changes made
                //    return response()->json(['status' => 'success', 'message' => 'No changes made.'], 200);
                //}
            } catch (\Exception $e) {
                // Handle exceptions
                return response()->json(['status' => 'failed', 'message' => $e->getMessage()], 422);

                // Rollback the transaction
                DB::rollback();
            }
        }

    }

    public function saveChangesIndividualGrade(Request $request){

        $individualGrade = Enrollee_Grade::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedIndividualGrade = $request->validate([
                'id' => 'required',
                'grades' => 'required|numeric|gt:0',
            ],[
                'grades.required' => "Grade is required.",
                'grades.numeric' => "Provided grade is invalid.",
                'grades.gt' => 'The grade field must be greater than 0.',
            ]);
            $individualGrade_update = $individualGrade->update($validatedIndividualGrade);

            if($individualGrade_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Grade was Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }

    public function saveChangesIndividualGradeAssessor(Request $request){

        $individualGrade = Enrollee_Assessor_Grade::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedIndividualGrade = $request->validate([
                'id' => 'required',
                'grades' => 'required|numeric|gt:0',
            ],[
                'grades.required' => "Grade is required.",
                'grades.numeric' => "Provided grade is invalid.",
                'grades.gt' => 'The grade field must be greater than 0.',
            ]);
            $individualGrade_update = $individualGrade->update($validatedIndividualGrade);

            if($individualGrade_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Grade was Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }

    public function activateDeactivateQualSchedEnrollee(Request $request){

        $enrollee = Enrollee::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedEnrollee = $request->validate([
                'id' => 'required',
                'qe_status' => 'required',
            ]);
            $enrollee_update = $enrollee->update($validatedEnrollee);

            if($enrollee_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Enrollee Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }
    public function activateDeactivateSubject(Request $request){

        $subject = Subjects::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedSubject = $request->validate([
                'id' => 'required',
                'subj_status' => 'required',
            ]);
            $subject_update = $subject->update($validatedSubject);

            if($subject_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Subject Status Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }

    public function approveStudRequestedDocs(Request $request){

        $subject = RequestedDocument::find($request->input('id'));

        try {
            DB::beginTransaction();
            $oneWeekAfterToday = now()->addWeek()->format('Y-m-d');
            $validatedSubject = $request->validate([
                'id' => 'required',
                'status' => 'required',
                'date_claim' => [
                    'required',
                    'date', // Basic date validation
                    'after_or_equal:' . $oneWeekAfterToday, // Ensure 'date_claim' is on or before one week after today
                ],
            ]);

            $subject_update = $subject->update($validatedSubject);

            if($subject_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Document Request Approved!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }

    public function disapproveStudRequestedDocs(Request $request){

        $subject = RequestedDocument::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedSubject = $request->validate([
                'id' => 'required',
                'status' => 'required'
            ]);

            $subject_update = $subject->update($validatedSubject);

            if($subject_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Document Request Disapproved!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }

    public function markas_claimed(Request $request){

        $subject = RequestedDocument::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedSubject = $request->validate([
                'id' => 'required',
                'status' => 'required'
            ]);

            $subject_update = $subject->update($validatedSubject);

            if($subject_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Document Request Mark as claimed!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }

    public function activateDeactivateQualification(Request $request){

        $subject = Qualification::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedSubject = $request->validate([
                'id' => 'required',
                'qual_status' => 'required',
            ]);
            $subject_update = $subject->update($validatedSubject);

            if($subject_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Qualification Status Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }

    public function updateEnrolledSubOffering_grade(Request $request){

        $subject = AdvisingEnrolledSubjects::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedSubject = $request->validate([
                'id' => 'required',
                'grade' => 'required|numeric',
            ]);
            $id = $validatedSubject['id'];
            $grade = $validatedSubject['grade'];

            // Check the details of $id
            $lookupData = DB::table('advising_enrolled_subjects as a')
                ->join('curriculum_subject_offering as b', 'b.id', '=', 'a.subjectOfferingID')
                ->join('subjects as c', 'c.id', '=', 'b.subjectID')
                ->join('users as d', 'd.id', '=', 'b.trainerID')
                ->where('a.id', $id)
                ->select('a.*', 'a.status as aes_status', 'b.*', 'c.*', 'd.*')
            //    ->where('a.status', 1)
                ->first();


                $query = "UPDATE advising_enrolled_subjects SET grade = ".$grade." WHERE id = ".$id;
                //$subject_update = DB::update($query, ['grade' => $grade, 'id' => $id]);
            if( $lookupData->aes_status == "1"){
                $reqDescription = $lookupData->lname.','.$lookupData->fname.' '.$lookupData->mname.' request edit of grades for '.$lookupData->subj_code.' | '.$lookupData->section.' | '.$lookupData->sy. ' | '.$lookupData->semester;

                $lookupData2 = DB::table('dop_request as a')
                    ->where('a.request', $reqDescription)
                    ->where('a.status', 1)
                    ->orderBy('a.id','DESC')
                    ->first();


                if ( $request->input('count') > 1 ) {
                    $validatedInfo2 = [
                        'dopRequestID' => $lookupData2->id,
                        'query' => $query
                    ];
                    $qualification2 = DopRequestQuery::create($validatedInfo2);
                    if($qualification2){
                        DB::commit();
                        return response()->json(['status'=> 'success', 'message' => 'Edit request successfully sent!'], 200);
                    }
                }else{
                        if($lookupData2){
                            DB::table('dop_request')
                                ->where('request', $reqDescription)
                                ->update(['status' => 0]);
                        }

                        $validatedInfo = [
                            'accountID' => $currentUser = auth()->user()->id,
                            'account_type' => 'Trainer',
                            'request' => $reqDescription,
                            'status' => 1,
                        ];
                        $qualification = DopRequest::create($validatedInfo);
                        $lastInsertedId = $qualification->id;

                        $validatedInfo2 = [
                            'dopRequestID' => $lastInsertedId,
                            'query' => $query
                        ];
                        $qualification2 = DopRequestQuery::create($validatedInfo2);

                        if($qualification && $qualification2){
                            DB::commit();
                            return response()->json(['status'=> 'success', 'message' => 'Edit request successfully sent!'], 200);
                        }
                }
             }else{
                DB::update("UPDATE advising_enrolled_subjects
                            SET grade = ?, status = 1
                            WHERE id = ?", [
                    $grade,
                    $id
                ]);

                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Grade successfully updated!'], 200);
            }

        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }

    public function activateDeactivateDiploma(Request $request){

        $diploma = Diploma::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedDiploma = $request->validate([
                'id' => 'required',
                'status' => 'required',
            ]);
            $diploma_update = $diploma->update($validatedDiploma);

            if($diploma_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Diploma Status Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }
    public function removeCurriculumSubjects(Request $request){

        $diploma = CurriculumSubjects::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedDiploma = $request->validate([
                'id' => 'required',
                'status' => 'required',
            ]);
            $diploma_update = $diploma->update($validatedDiploma);

            if($diploma_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Subject Successfully Removed!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }
    public function removeCurriculumSubjectsOffering(Request $request){

        $diploma = SubjectOffering::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedDiploma = $request->validate([
                'id' => 'required',
                'status' => 'required',
            ]);
            $diploma_update = $diploma->update($validatedDiploma);

            if($diploma_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Subject Offering Successfully Removed!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }
    public function activateDeactivateDiplomaCurriculum(Request $request){

        $diploma = DiplomaCurriculum::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedDiploma = $request->validate([
                'id' => 'required',
                'status' => 'required',
            ]);
            $diploma_update = $diploma->update($validatedDiploma);

            if($diploma_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Curriculum Status Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }

    public function removeEnrolledSubject(Request $request){

        $diploma = AdvisingEnrolledSubjects::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedDiploma = $request->validate([
                'id' => 'required',
                'status' => 'required',
            ]);
            $diploma_update = $diploma->update($validatedDiploma);

            if($diploma_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Subject Successfully Removed!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }

    public function activateDeactivateTMC(Request $request){

        $trainerTMC = TrainerTMC::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedTrainerTMC = $request->validate([
                'id' => 'required',
                'ta_status' => 'required',
            ]);
            $trainerTMC_update = $trainerTMC->update($validatedTrainerTMC);

            if($trainerTMC_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Trainer TMC Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }
    public function activateDeactivateNTTC(Request $request){

        $trainerNTTC = TrainerNTTC::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedTrainerNTTC = $request->validate([
                'id' => 'required',
                'ta_status' => 'required',
            ]);
            $trainerNTTC_update = $trainerNTTC->update($validatedTrainerNTTC);

            if($trainerNTTC_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Trainer NTTC Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }
    public function verifyThePassword(Request $request){

        $enteredPassword = $request->input('password');
        $userPassword = auth()->user()->password;

        if (Hash::check($enteredPassword, $userPassword)) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }

    }
    public function activateDeactivateTrainer(Request $request){

        $trainer = User::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedTrainer = $request->validate([
                'id' => 'required',
                'status' => 'required',
            ]);
            $trainer_update = $trainer->update($validatedTrainer);

            if($trainer_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Trainer Status Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }
    public function activateDeactivateAssessor(Request $request){

        $assessor = User::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedAssessor = $request->validate([
                'id' => 'required',
                'status' => 'required',
            ]);
            $assessor_update = $assessor->update($validatedAssessor);

            if($assessor_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Assessor Status Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }
    public function activateDeactivateUser(Request $request){

        $user = User::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedUser = $request->validate([
                'id' => 'required',
                'status' => 'required',
            ]);
            $user_update = $user->update($validatedUser);

            if($user_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'User Status Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }
    public function activateDeactivateTrainerQual(Request $request){

        $trainerqual = TrainerQualification::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedTrainerQual = $request->validate([
                'id' => 'required',
                'tq_status' => 'required',
            ]);
            $trainerqual_update = $trainerqual->update($validatedTrainerQual);

            if($trainerqual_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Qualification Status Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }
    public function activateDeactivateAssessorQual(Request $request){

        $assessorqual = AssessorQualification::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedAssessorQual = $request->validate([
                'id' => 'required',
                'aq_status' => 'required',
            ]);
            $assessorqual_update = $assessorqual->update($validatedAssessorQual);

            if($assessorqual_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Qualification Status Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }
    public function activateDeactivateQualCompetency(Request $request){

        $qualcomp = QualificationCompetency::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedQualComp = $request->validate([
                'id' => 'required',
                'comp_status' => 'required',
            ]);
            $qualcomp_update = $qualcomp->update($validatedQualComp);

            if($qualcomp_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Competency Status Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }
    public function approveDisapproveRequestEdit(Request $request){
        try {
            DB::beginTransaction();

            $validatedQualComp = $request->validate([
                'id' => 'required',
                'status' => 'required',
            ]);

            $id = $request->input('id');
            $qualcomp = DopRequest::find($id);
            $qualcomp_update = $qualcomp->update($validatedQualComp);

            if($qualcomp_update && ($request->input('status')==2) ){

                $quer = DB::table("dop_request_query")
                    ->where("dopRequestID", "=", $id )
                    ->get();

                foreach ($quer as $query) {
                    DB::statement($query->query);
                }

                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Request has been approved!'], 200);
            }else{
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Request has been disapproved!'], 200);
            }
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
        }
    }


    public function saveChangesSubjectDetails(Request $request){
        $subject = Subjects::find($request->input('subj_id'));
        if(!$subject){
            return response()->json([
                'status' => 'failed',
                'message' => 'Subject not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();

                $validatedSubject = $request->validate([
                    'subj_code' => 'required|string',
                    'subj_description' => 'required|string',
                    'lec_units' => 'required|numeric',
                    'lab_units' => 'required|numeric',
                    'units' => 'required|numeric',
                    'credit' => 'nullable|numeric',
                    'prerequisites' => 'nullable|array',
                    'prerequisites.*' => 'numeric|exists:subjects,id',
                    'custom_prerequisite' => 'nullable|string|max:1000',
                ],[
                    'subj_code.required' => 'The subject code is required.',
                    'subj_description.required' => 'The subject description is required.',
                    'lec_units.max' => 'The lecture units must not exceed 15.',
                    'lec_units.gte' => 'The lecture units must not below 1.',
                    'lab_units.max' => 'The laboratory units must not exceed 15.',
                    'lab_units.gte' => 'The laboratory units must not below 1.',
                    'units.not_in' => 'The Total units must not below 1.',
                    'prerequisites.*.exists' => 'One or more selected prerequisites do not exist.',
                ]);

                $prerequisites = $validatedSubject['prerequisites'] ?? [];
                unset($validatedSubject['prerequisites']);

                $subject_update = $subject->update($validatedSubject);

                if($subject_update){
                    $subject->prerequisites()->sync($prerequisites);
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Subject Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                DB::rollback();
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            }
        }
    }
    public function saveChangesQualificationCompetencyDetails(Request $request){
        $qualificationCompetency = QualificationCompetency::find($request->input('id'));

        if(!$qualificationCompetency){
            return response()->json([
                'status' => 'failed',
                'message' => 'Qualification Competency not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();

                $validatedQualification = $request->validate([
                    'comp_category' => 'required|string',
                    'comp_desc' => 'required|string'
                ]);
                $validatedQualification['updated_at'] = now();
                $qualification_update = $qualificationCompetency->update($validatedQualification);

                if($qualification_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Qualification Competency Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);

                DB::rollback();
            }
        }
    }
    public function saveChangesQualificationDetails(Request $request){
        $qualification = Qualification::find($request->input('qual_id'));
        if(!$qualification){
            return response()->json([
                'status' => 'failed',
                'message' => 'Qualification not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();

                $validatedQualification = $request->validate([
                    'qual_description' => 'required|string',
                    'qual_code' => 'required|string',
                    'nc_type' => 'required|string',
                    'nominal_hours' => 'required|integer',
                    'actual_hours' => 'required|integer',
                ]);
                $validatedQualification['updated_at'] = now();
                $qualification_update = $qualification->update($validatedQualification);

                if($qualification_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Qualification Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);

                DB::rollback();
            }
        }
    }


    public function saveChangesEnrollee(Request $request){
        $enrollee = Enrollee::find($request->input('id'));
        if(!$enrollee){
            return response()->json([
                'status' => 'failed',
                'message' => 'Enrollee id not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();

                $validatedEnrollee = $request->validate([
                    'id' => 'required|integer',
                    'scholarship' => 'required|string',
                ], [
                    'scholarship.required' => "Scholarship Field is required.",
                    'scholarship.string' => "Scholarship Field is invalid.",
                ]);
                $enrollee_update = $enrollee->update($validatedEnrollee);

                if($enrollee_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Enrollee Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);

                DB::rollback();
            }
        }
    }

    public function saveChangesTMCTrainerDetails(Request $request){
        $trainerTMC = TrainerTMC::find($request->input('trainer_assessor_tmcID'));
        if(!$trainerTMC){
            return response()->json([
                'status' => 'failed',
                'message' => 'Trainer TMC not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();

                $validatedTrainerTMC = $request->validate([
                    'certificate_no' => 'required|string',
                    'level' => 'required|string',
                    'issued_on' => 'required|date',
                    'valid_until' => 'required|date|after_or_equal:issued_on|date|before_or_equal:+' . now()->subDays(30)->format('Y-m-d'),
                ], [
                    'certificate_no.required' => "Certificate # is required.",
                    'level.required' => "Level is required.",
                    'issued_on.required' => "Date issued is required.",
                    'valid_until.required' => 'The valid until date is required.',
                    'valid_until.date' => 'The valid until field must be a valid date.',
                    'valid_until.after_or_equal' => 'The valid until date must be after or equal to the issued on date.',
                    'valid_until.before_or_equal' => 'The valid until date must be before or equal to ' . now()->subDays(30)->format('Y-m-d'),
                ]);

                // Check if there are any changes before updating
                $changesDetected = false;
                foreach ($validatedTrainerTMC as $key => $value) {
                    if ($trainerTMC->$key != $value) {
                        $changesDetected = true;
                        break;
                    }
                }

                if (!$changesDetected) {
                     return response()->json(['status' => 'success', 'message' => 'No changes made.'], 200);
                }

                /*   $quer = DB::table('trainer_assessor_tmc')
                    ->where('trainer_assessor_tmcID', $request->input('trainer_assessor_tmcID2'))
                    ->where('level', $request->input('level'))
                    ->where('owner_type', "Trainer")
                    ->get();

                if( $quer->count() > 0 ){
                    return response()->json([ 'status' => 'failed', 'message' => 'TM Level '.$request->input('level').' for this user already exist!'],300);
                } */
                // Update Trainer TMC details
                $trainerTMC_update = $trainerTMC->update($validatedTrainerTMC);

                if($trainerTMC_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Trainer TMC Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function saveChangesTMCAssessorDetails(Request $request){
        $trainerTMC = TrainerTMC::find($request->input('trainer_assessor_tmcID'));
        if(!$trainerTMC){
            return response()->json([
                'status' => 'failed',
                'message' => 'Trainer TMC not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();

                $validatedTrainerTMC = $request->validate([
                    'certificate_no' => 'required|string',
                    'level' => 'required|string',
                    'issued_on' => 'required|date',
                    'valid_until' => 'required|date|after_or_equal:issued_on|date|before_or_equal:+' . now()->subDays(30)->format('Y-m-d'),
                ], [
                    'certificate_no.required' => "Certificate # is required.",
                    'level.required' => "Level is required.",
                    'issued_on.required' => "Date issued is required.",
                    'valid_until.required' => 'The valid until date is required.',
                    'valid_until.date' => 'The valid until field must be a valid date.',
                    'valid_until.after_or_equal' => 'The valid until date must be after or equal to the issued on date.',
                    'valid_until.before_or_equal' => 'The valid until date must be before or equal to ' . now()->subDays(30)->format('Y-m-d'),
                ]);

                // Check if there are any changes before updating
                $changesDetected = false;
                foreach ($validatedTrainerTMC as $key => $value) {
                    if ($trainerTMC->$key != $value) {
                        $changesDetected = true;
                        break;
                    }
                }

                if (!$changesDetected) {
                     return response()->json(['status' => 'success', 'message' => 'No changes made.'], 200);
                }

                /*  $quer = DB::table('trainer_assessor_tmc')
                    ->where('trainer_assessor_tmcID', $request->input('trainer_assessor_tmcID2'))
                    ->where('level', $request->input('level'))
                    ->where('owner_type', "Assessor")
                    ->get();

                if( $quer->count() > 0 ){
                    return response()->json([ 'status' => 'failed', 'message' => 'TM Level '.$request->input('level').' for this assessor already exist!'],300);
                } */
                // Update Trainer TMC details
                $trainerTMC_update = $trainerTMC->update($validatedTrainerTMC);

                if($trainerTMC_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Assessor TMC Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function saveChangesNTTCTrainerDetails(Request $request){
        $trainerNTTC = TrainerNTTC::find($request->input('id'));
        if(!$trainerNTTC){
            return response()->json([
                'status' => 'failed',
                'message' => 'Trainer NTTC not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();

                $validatedTrainerNTTC = $request->validate([
                    'qualificationID' => 'required',
                    'certificate_no' => 'required|string',
                    'level' => 'required|string',
                    'issued_on' => 'required|date',
                    'valid_until' => 'required|date|after_or_equal:issued_on',
                ], [
                    'qualificationID.required' => "Qualification is required.",
                    'certificate_no.required' => "Certificate # is required.",
                    'level.required' => "Level is required.",
                    'issued_on.required' => "Date issued is required.",
                    'valid_until.required' => 'The valid until date is required.',
                    'valid_until.date' => 'The valid until field must be a valid date.',
                    'valid_until.after_or_equal' => 'The valid until date must be after or equal to the issued on date.'
                ]);

                 // Check if there are any changes before updating
                 $changesDetected = false;
                 foreach ($validatedTrainerNTTC as $key => $value) {
                     if ($trainerNTTC->$key != $value) {
                         $changesDetected = true;
                         break;
                     }
                 }

                 if (!$changesDetected) {
                      return response()->json(['status' => 'success', 'message' => 'No changes made.'], 200);
                 }

                $trainerNTTC_update = $trainerNTTC->update($validatedTrainerNTTC);

                if($trainerNTTC_update){
                    DB::commit();

                    return response()->json(['status'=> 'success', 'message' =>  $request->input('owner_type').' NTTC Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function saveChangesTrainerDetails(Request $request){
        $trainer = User::find($request->input('trainerid'));
        if(!$trainer){
            return response()->json([
                'status' => 'failed',
                'message' => 'Trainer not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();

                $validatedTrainer = $request->validate([
                    'fname' => 'required|string',

                    'lname' => 'required|string',
                   'email' => ['required','email',Rule::unique('users', 'email')->ignore($trainer->id)],
                ], [
                    'fname.required' => "First name is required.",
                    'mname.required' => "Middle name is required.",
                    'lname.required' => "Last name is required.",
                    'email.required' => "Email address is required.",
                ]);
                $validatedTrainer['mname'] = $request->input('mname');
                $trainer_update = $trainer->update($validatedTrainer);

                if($trainer_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Trainer Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);

                DB::rollback();
            }
        }
    }

    public function saveChangesAssessorDetails(Request $request){
        $assessor = User::find($request->input('assessorid'));
        if(!$assessor){
            return response()->json([
                'status' => 'failed',
                'message' => 'Assessor not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();

                $validatedAssessor = $request->validate([
                    'fname' => 'required|string',
                    'lname' => 'required|string',
                    'email' => ['required','email',Rule::unique('users', 'email')->ignore($assessor->id)],
                ], [
                    'fname.required' => "First name is required.",
                    'fname.string' => "The first name must be a string.",

                    'lname.required' => "Last name is required.",
                    'lname.string' => "The last name must be a string.",
                    'email.required' => "Email address is required.",
                ]);
                $validatedAssessor['mname'] = $request->input('mname');
                $assessor_update = $assessor->update($validatedAssessor);

                if($assessor_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Assessor Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);

                DB::rollback();
            }
        }
    }

    public function saveChangesTrainerQualificationDetails(Request $request){
        $trainerqualification = TrainerQualification::find($request->input('trainerqualid'));

        if(!$trainerqualification){
            return response()->json([
                'status' => 'failed',
                'message' => 'Trainer Qualification not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();

                $validatedTrainerQualification = $request->validate([
                    'qualificationID' => 'required|integer',
                    'date_started' => 'required|date',
                    'date_finished' => 'required|date',
                    'date_assessment' => 'required|string',
                    'area_conducted' => 'required|string',
                    'learning_delivery' => 'required|string',
                    'category' => 'required|string',
                    'sy' => 'required',
                    'COCdetails' => '',
                    'COCorComplete' => ''
                ], [
                    'date_started.required' => 'The start date is required.',
                    'date_started.date' => 'The start date must be a valid date.',
                    'date_finished.required' => 'The finish date is required.',
                    'date_finished.date' => 'The finish date must be a valid date.',
                    'date_assessment.required' => 'The assessment date is required.',
                    'date_assessment.date' => 'The assesssment date must be a valid date.',
                    'area_conducted.required' => 'The area conducted is required.',
                    'area_conducted.string' => 'The area conducted must be a string.',
                ]
                );
                $trainerqualification_update = $trainerqualification->update($validatedTrainerQualification);

                if($trainerqualification_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Qualification Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);

                DB::rollback();
            }
        }
    }

    public function saveChangesAssessorQualificationDetails(Request $request){
        $assessorqualification = AssessorQualification::find($request->input('assessorqualid'));

        if(!$assessorqualification){
            return response()->json([
                'status' => 'failed',
                'message' => 'Assessor Qualification not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();

                $validatedAssessorQualification = $request->validate([
                    'accreditation_number' => 'required|string',
                    'date_accredited' => 'required|date',
                    'date_expiry' => 'required|date'
                ], [
                    'accreditation_number.required' => 'The accreditation number is required.',
                    'date_accredited.required' => 'The date accredited is required.',
                    'date_accredited.date' => 'Please enter a valid date for accreditation.',
                    'date_expiry.required' => 'The expiry date is required.',
                    'date_expiry.date' => 'Please enter a valid date for expiry.'
                ]
                );
                $assessorqualification_update = $assessorqualification->update($validatedAssessorQualification);

                if($assessorqualification_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Qualification Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);

                DB::rollback();
            }
        }
    }

    public function studentInfoTor(Request $request){
        $data = $request->all();

        $quer2 = DB::table('qualification_enrollee')
                    ->join('users', 'users.id', '=', 'qualification_enrollee.user_id')
                    ->join('user_profile', 'user_profile.user_id', '=', 'qualification_enrollee.user_id')
                    ->where('qualification_enrollee.id', $data['id'])
                    ->get();
        return $quer2;
    }

    public function getSemSyUserlogged(){
        $currentUser = auth()->user()->id;
        $quer2 = DB::table('working_sem_sy as a')
                    ->where('a.user_id', $currentUser)
                    ->get();
        return $quer2;
    }
    public function getSemSyUserlogged2(){
        $currentUser = auth()->user()->id;
        $quer2 = DB::table('working_sem_sy as a')
                    ->where('a.user_id', $currentUser)
                    ->first();
        return $quer2;
    }

    public function qualificationInfoTor(Request $request){
        $data = $request->all();

        $quer2 = DB::table('qualification_enrollee')
                    ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
                    ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
                    ->where('qualification_enrollee.id', $data['id'])
                    ->get();
        return $quer2;
    }

    public function getStudentDiplomaInTOR($student, $w_sy = null, $w_semester = null) {
        $query = DB::table('advising as a')
                ->join('advising_enrolled_subjects as b', 'b.advisingID', '=', 'a.id')
                ->join('curriculum_subject_offering as c', 'c.id', '=', 'b.subjectOfferingID')
                ->join('diploma_curriculum as d', 'd.id', '=', 'c.diplomaCurriculumID')
                ->join('diploma as e', 'e.id', '=', 'd.diplomaID')
                ->where('a.user_id', '=', $student);
        if ($w_sy && $w_semester) {
            $query = $query->where('a.adv_sy', $w_sy)->where('a.adv_semester', $w_semester);
        }
        $quer2 = $query->select('e.*','a.adv_sy')->first();
        return $quer2;
    }
    public function getYearLevelsDiplomaInTOR($student, $w_sy = null, $w_semester = null) {
        $query = DB::table('advising as a')
                ->where('a.user_id', '=', $student);
        if ($w_sy && $w_semester) {
            $query = $query->where('a.adv_sy', $w_sy)->where('a.adv_semester', $w_semester);
        }
        $quer2 = $query->select('a.*')->get();
        return $quer2;
    }
    public function getYearLevelsDiplomaInTORJSON(Request $request) {
        $selectedSemSy = $this->getSemSyUserlogged2();
        $w_semester = optional($selectedSemSy)->w_semester;
        $w_sy = optional($selectedSemSy)->w_sy;
        $query = DB::table('advising as a')
                ->where('a.user_id', '=', $request->id)
                ->where('a.adv_sy', $w_sy)
                ->where('a.adv_semester', $w_semester);
        $quer2 = $query->select('a.*')->get();
        return $quer2;
    }

    /**
     * View subject completion list page
     *
     * @return \Illuminate\View\View
     */
    public function view_subject_completion_list()
    {
        $page_title = 'Subject Completions';
        return view('admin.subject_completion_list', [
            'page_title' => $page_title
        ]);
    }

    /**
     * DataTable for subject completions
     *
     * @return mixed
     */
    public function datatable_subject_completion_list()
    {
        try {
            $completions = DB::table('subject_completions as sc')
                ->leftJoin('advising_enrolled_subjects as aes', 'aes.id', '=', 'sc.advisingEnrolledSubjectsID')
                ->leftJoin('advising as adv', 'adv.id', '=', 'aes.advisingID')
                ->leftJoin('users as student', 'student.id', '=', 'adv.user_id')
                ->leftJoin('curriculum_subject_offering as cso', 'cso.id', '=', 'aes.subjectOfferingID')
                ->leftJoin('users as trainer', 'trainer.id', '=', 'cso.trainerID')
                ->leftJoin('subjects as subj', 'subj.id', '=', 'cso.subjectID')
                ->select(
                    'sc.id',
                    'sc.advisingEnrolledSubjectsID',
                    'sc.completionType',
                    'sc.previousGrade',
                    'sc.compliedGrade',
                    'sc.date',
                    'sc.time',
                    DB::raw('IFNULL(CONCAT(student.lname, ", ", student.fname, " ", student.mname), "N/A") as studentName'),
                    DB::raw('IFNULL(CONCAT(trainer.lname, ", ", trainer.fname, " ", trainer.mname), "N/A") as trainerName'),
                    DB::raw('IFNULL(CONCAT(subj.subj_code, " - ", subj.subj_description), "N/A") as subject'),
                    DB::raw('IFNULL(CONCAT(adv.adv_sy, " ", adv.adv_semester), "N/A") as sySem')
                )
                ->orderBy('sc.date', 'DESC')
                ->orderBy('sc.time', 'DESC')
                ->get();

            return DataTables::of($completions)
                ->editColumn('previousGrade', function($row) {
                    return $row->previousGrade == 1000 ? 'INC' : $row->previousGrade;
                })
                ->make(true);
        } catch (\Exception $e) {
            \Log::error('Subject Completions DataTable Error: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());

            return response()->json([
                'draw' => request('draw', 0),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => $e->getMessage()
            ], 200);
        }
    }

    /**
     * Verify user password for comply modal access
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyPasswordComply(Request $request)
    {
        try {
            $password = $request->input('password');
            $advEnrolledSubID = $request->input('advEnrolledSubID');

            // Get current authenticated user
            $user = Auth::user();

            // Verify password
            if (Hash::check($password, $user->password)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Password verified successfully',
                    'user_id' => $user->id,
                    'advEnrolledSubID' => $advEnrolledSubID
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid password. Please try again.'
                ], 401);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify user password for ending qualification schedule
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyPasswordEndQual(Request $request)
    {
        try {
            $password = $request->input('password');
            $trainerQualID = $request->input('trainerQualID');

            // Get current authenticated user
            $user = Auth::user();

            // Verify password
            if (Hash::check($password, $user->password)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Password verified successfully'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid password. Please try again.'
                ], 401);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save comply grades to database
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function saveComplyGrades(Request $request)
    {
        try {
            $advEnrolledSubID = $request->input('advEnrolledSubID');
            $grade = $request->input('grade');

            \Log::info('Save Comply Grades - Input:', [
                'advEnrolledSubID' => $advEnrolledSubID,
                'grade' => $grade,
                'type_of_id' => gettype($advEnrolledSubID)
            ]);

            // Validate inputs
            if (!$advEnrolledSubID || $advEnrolledSubID === '') {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid enrollment record'
                ], 400);
            }

            if ($grade === null || $grade === '') {
                return response()->json([
                    'success' => false,
                    'message' => 'Grade is required'
                ], 400);
            }

            $gradeNum = (float) $grade;
            if ($gradeNum < 0 || $gradeNum > 100) {
                return response()->json([
                    'success' => false,
                    'message' => 'Grade must be between 0 and 100'
                ], 400);
            }

            // Check if record exists - with detailed logging
            $allRecords = DB::table('advising_enrolled_subjects')->select('id')->get();
            \Log::info('All IDs in advising_enrolled_subjects:', ['ids' => $allRecords->pluck('id')->toArray()]);

            $recordExists = DB::table('advising_enrolled_subjects')
                ->where('id', $advEnrolledSubID)
                ->exists();

            \Log::info('Record exists check:', [
                'looking_for_id' => $advEnrolledSubID,
                'exists' => $recordExists
            ]);

            if (!$recordExists) {
                \Log::warning('Record not found for ID: ' . $advEnrolledSubID);
                return response()->json([
                    'success' => false,
                    'message' => 'Enrollment record not found. Looking for ID: ' . $advEnrolledSubID
                ], 404);
            }

            // Get the previous grade before updating
            $previousRecord = DB::table('advising_enrolled_subjects')
                ->where('id', $advEnrolledSubID)
                ->first();

            $previousGrade = $previousRecord ? $previousRecord->grade : 1000;

            \Log::info('Previous grade:', ['grade' => $previousGrade]);

            // Update the grade in database
            $updated = DB::table('advising_enrolled_subjects')
                ->where('id', $advEnrolledSubID)
                ->update([
                    'grade' => $gradeNum,
                    'updated_at' => Carbon::now()
                ]);

            \Log::info('Update result:', ['rows_updated' => $updated]);

            if ($updated) {
                try {
                    // Insert completion record into subject_completions table
                    $user = Auth::user();

                    // Determine completion type based on previous grade
                    $completionType = ($previousGrade == 1000) ? 'INC' : 'Removal';

                    DB::table('subject_completions')->insert([
                        'advisingEnrolledSubjectsID' => $advEnrolledSubID,
                        'completionType' => $completionType,
                        'adminID' => $user->id,
                        'date' => Carbon::now()->toDateString(),
                        'time' => Carbon::now()->toTimeString(),
                        'previousGrade' => $previousGrade,
                        'compliedGrade' => $gradeNum,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ]);

                    \Log::info('Completion record inserted successfully');
                } catch (\Exception $completionError) {
                    \Log::warning('Failed to insert completion record: ' . $completionError->getMessage());
                    // Don't fail the grade save if completion record fails
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Grade saved successfully',
                    'advEnrolledSubID' => $advEnrolledSubID,
                    'grade' => $gradeNum
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update grade'
                ], 500);
            }
        } catch (\Exception $e) {
            \Log::error('Save Comply Grades Error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Error saving grade: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get credited subjects for a student
     */
    public function getCreditedSubjects($studentId)
    {
        try {
            $creditedSubjects = DB::table('credited_subjects as cs')
                ->join('subjects as s', 's.id', '=', 'cs.subjectID')
                ->where('cs.user_id', $studentId)
                ->where('cs.status', 1)
                ->select(
                    'cs.*',
                    's.subj_code',
                    's.subj_description'
                )
                ->orderBy('cs.created_at', 'desc')
                ->get();

            return response()->json([
                'status' => 'success',
                'data' => $creditedSubjects
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error loading credited subjects: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a new credited subject
     */
    public function storeCreditedSubject(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_id' => 'required|numeric|exists:users,id',
                'subjectID' => 'required|numeric|exists:subjects,id',
                'grade' => 'required|numeric|min:1|max:5',
                'source' => 'nullable|string|max:255',
                'semester' => 'nullable|string|max:50',
                'sy' => 'nullable|string|max:50',
                'remarks' => 'nullable|string',
            ]);

            // Check if this subject is already credited for this student
            $exists = DB::table('credited_subjects')
                ->where('user_id', $validated['user_id'])
                ->where('subjectID', $validated['subjectID'])
                ->where('status', 1)
                ->exists();

            if ($exists) {
                return response()->json([
                    'status' => 'failed',
                    'message' => 'This subject is already credited for this student'
                ], 422);
            }

            $validated['processed_by'] = auth()->id();
            $validated['status'] = 1;
            $validated['created_at'] = now();
            $validated['updated_at'] = now();

            DB::table('credited_subjects')->insert($validated);

            return response()->json([
                'status' => 'success',
                'message' => 'Credited subject added successfully'
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Error adding credited subject: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update a credited subject
     */
    public function updateCreditedSubject(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'subjectID' => 'required|numeric|exists:subjects,id',
                'grade' => 'required|numeric|min:1|max:5',
                'source' => 'nullable|string|max:255',
                'semester' => 'nullable|string|max:50',
                'sy' => 'nullable|string|max:50',
                'remarks' => 'nullable|string',
            ]);

            // Check if the credited subject exists
            $creditedSubject = DB::table('credited_subjects')->where('id', $id)->first();
            if (!$creditedSubject) {
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Credited subject not found'
                ], 404);
            }

            // Check if updating to a different subject that already exists for this student
            if ($validated['subjectID'] != $creditedSubject->subjectID) {
                $exists = DB::table('credited_subjects')
                    ->where('user_id', $creditedSubject->user_id)
                    ->where('subjectID', $validated['subjectID'])
                    ->where('id', '!=', $id)
                    ->where('status', 1)
                    ->exists();

                if ($exists) {
                    return response()->json([
                        'status' => 'failed',
                        'message' => 'This subject is already credited for this student'
                    ], 422);
                }
            }

            $validated['updated_at'] = now();

            DB::table('credited_subjects')
                ->where('id', $id)
                ->update($validated);

            return response()->json([
                'status' => 'success',
                'message' => 'Credited subject updated successfully'
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Error updating credited subject: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a credited subject
     */
    public function deleteCreditedSubject($id)
    {
        try {
            $creditedSubject = DB::table('credited_subjects')->where('id', $id)->first();
            if (!$creditedSubject) {
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Credited subject not found'
                ], 404);
            }

            // Soft delete by setting status to 0
            DB::table('credited_subjects')
                ->where('id', $id)
                ->update([
                    'status' => 0,
                    'updated_at' => now()
                ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Credited subject deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Error deleting credited subject: ' . $e->getMessage()
            ], 500);
        }
    }

    public function enrollToBlock(Request $request){
        $advisingID = $request->input('advisingID');
        $section = $request->input('section');

        if(!$advisingID || !$section){
            return response()->json([
                'status' => 'failed',
                'message' => 'Missing required parameters'
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Get the diploma ID from advising
            $advising = DB::table('advising')
                ->where('id', $advisingID)
                ->first();

            if(!$advising){
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Advising record not found'
                ], 422);
            }

            $selectedSemSy = $this->getSemSyUserlogged2();
            $w_sy = optional($selectedSemSy)->w_sy;
            $w_semester = optional($selectedSemSy)->w_semester;

            // Get all subject offerings for the diploma and section
            $subjectOfferings = DB::table('diploma_curriculum as dc')
                ->join('curriculum_subject_offering as cso', 'cso.diplomaCurriculumID', '=', 'dc.id')
                ->where('dc.diplomaID', $advising->diplomaID)
                ->where('cso.section', $section)
                ->where('cso.semester', $w_semester)
                ->where('cso.sy', $w_sy)
                ->where('cso.status', 1)
                ->select('cso.id as csoID')
                ->get();

            if($subjectOfferings->isEmpty()){
                DB::rollback();
                return response()->json([
                    'status' => 'failed',
                    'message' => 'No subjects found for the selected section'
                ], 422);
            }

            $enrolledCount = 0;
            $skippedCount = 0;

            // Enroll student in all subjects in the block
            foreach($subjectOfferings as $offering){
                // Check if already enrolled
                $alreadyEnrolled = DB::table('advising_enrolled_subjects')
                    ->where('advisingID', $advisingID)
                    ->where('subjectOfferingID', $offering->csoID)
                    ->where('status', 1)
                    ->exists();

                if(!$alreadyEnrolled){
                    AdvisingEnrolledSubjects::create([
                        'advisingID' => $advisingID,
                        'subjectOfferingID' => $offering->csoID,
                        'grade' => 0,
                        'status' => 0
                    ]);
                    $enrolledCount++;
                } else {
                    $skippedCount++;
                }
            }

            DB::commit();

            $message = "Successfully enrolled {$enrolledCount} subject(s) to block {$section}";
            if($skippedCount > 0){
                $message .= " ({$skippedCount} already enrolled)";
            }

            return response()->json([
                'status' => 'success',
                'message' => $message
            ], 200);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => 'failed',
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function removeFromBlock(Request $request){
        $advisingID = $request->input('advisingID');
        $section = $request->input('section');

        if(!$advisingID || !$section){
            return response()->json([
                'status' => 'failed',
                'message' => 'Missing required parameters'
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Get the diploma ID from advising
            $advising = DB::table('advising')
                ->where('id', $advisingID)
                ->first();

            if(!$advising){
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Advising record not found'
                ], 422);
            }

            $selectedSemSy = $this->getSemSyUserlogged2();
            $w_sy = optional($selectedSemSy)->w_sy;
            $w_semester = optional($selectedSemSy)->w_semester;

            // Get all subject offerings for the diploma and section
            $subjectOfferings = DB::table('diploma_curriculum as dc')
                ->join('curriculum_subject_offering as cso', 'cso.diplomaCurriculumID', '=', 'dc.id')
                ->where('dc.diplomaID', $advising->diplomaID)
                ->where('cso.section', $section)
                ->where('cso.semester', $w_semester)
                ->where('cso.sy', $w_sy)
                ->where('cso.status', 1)
                ->select('cso.id as csoID')
                ->get();

            if($subjectOfferings->isEmpty()){
                DB::rollback();
                return response()->json([
                    'status' => 'failed',
                    'message' => 'No subjects found for the selected section'
                ], 422);
            }

            $removedCount = 0;
            $notFoundCount = 0;

            // Remove student from all subjects in the block
            foreach($subjectOfferings as $offering){
                $removed = DB::table('advising_enrolled_subjects')
                    ->where('advisingID', $advisingID)
                    ->where('subjectOfferingID', $offering->csoID)
                    ->delete();

                if($removed > 0){
                    $removedCount++;
                } else {
                    $notFoundCount++;
                }
            }

            DB::commit();

            $message = "Successfully removed {$removedCount} subject(s) from block {$section}";
            if($notFoundCount > 0){
                $message .= " ({$notFoundCount} not found)";
            }

            return response()->json([
                'status' => 'success',
                'message' => $message
            ], 200);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => 'failed',
                'message' => $e->getMessage()
            ], 422);
        }
    }

}

