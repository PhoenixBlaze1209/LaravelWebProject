<?php
namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMailable;


class ContactController extends Controller
{
public function send(Request $req)
{
$data = $req->validate([
'name' => 'required|string|max:255',
'email' => 'required|email',
'message' => 'required|string'
]);


// send mail (uses .env SMTP settings)
Mail::to(config('mail.from.address'))->send(new ContactFormMailable($data));


return back()->with('success', 'Message sent — we will reply by email.');
}
}