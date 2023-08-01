<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class Mailer extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;
    protected $isSuccess, $logo;
    public $data;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->logo = asset('assets/media/dopi-logo.png');
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $baseUrl = url('/');
        return $this->subject('Welcome to DOPI Student Management System')
                    ->view('emails.welcome',['name'=>$this->data['name'], 'logo' => $this->logo,'password'=>$this->data['password'],'url' => $baseUrl,'userid'=>Crypt::encryptString($this->data['id'])]);
        
    }
}
