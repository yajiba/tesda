# Assessor Data Seeder

This seeder creates test data for the assessor dashboard and analytics features. It populates the database with realistic data to help test and visualize the assessor statistics and student performance metrics.

## What the Seeder Creates

1. **Uses Existing Assessor Account**
   - The seeder uses the existing assessor with ID 4
   - No new assessor account is created

2. **Test Students** (up to 20)
   - With random names and credentials
   - All with the role of Student

3. **Test Qualifications** (if less than 5 exist)
   - Computer Programming NC IV
   - Computer Systems Network and Security NC III
   - Database Systems Development NC IV
   - Game Programming NC III
   - Mobile App Development NC III

4. **Qualification Competencies**
   - 9 competencies per qualification (3 Basic, 3 Common, 3 Core)

5. **Test Trainers** (if less than 3 exist)
   - With random names and credentials
   - All with the role of Trainer

6. **Assessor Qualifications**
   - Links the assessor (ID 4) to all available qualifications
   - With random accreditation numbers and dates

7. **Trainer Qualifications**
   - Links trainers to qualifications with a 50% probability
   - With realistic dates and school years
   - All set to 2024-2025 school year

8. **Qualification Enrollees and Assessments**
   - Each student enrolled in 1-3 qualifications
   - Mix of pending (30%) and completed (70%) assessments
   - Completed assessments have grades with realistic distribution:
     - Competent (Grade 1): 60%
     - Competent (Grade 2): 15%
     - Competent (Grade 3): 5%
     - Not Yet Competent (Grade 4): 15%
     - Not Yet Competent (Grade 5): 5%
   - All data is for 2024-2025 school year

9. **Working Semester and School Year**
   - Sets the current semester to "2nd Semester"
   - Sets the current school year to "2024-2025"

## How to Use

1. Make sure the required tables exist in your database (run migrations if needed)
2. Ensure an assessor with ID 4 exists in your database
3. Run the seeder with the following command:

```bash
php artisan db:seed --class=AssessorDataSeeder
```

4. Alternatively, you can run all seeders including this one:

```bash
php artisan db:seed
```

5. Log in with the existing assessor account (ID 4)

6. Navigate to the assessor dashboard and analytics pages to see the generated data

## Notes

- The seeder checks for existing data and only adds what's missing
- It creates data with varying dates to generate meaningful trend charts
- Student assessment data has a realistic distribution of grades
- You can run this seeder multiple times to add more data
- If you want to reset all data before seeding, run:

```bash
php artisan migrate:fresh --seed
```

**Warning:** The above command will erase ALL data in your database and run all migrations and seeders. 
