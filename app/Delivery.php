<?php
namespace App;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

final class Delivery
{
    // Called in the same transaction as the form record.
    public static function record(string $source, int $id): void
    {
        $ids = [];
        foreach (['company', 'customer'] as $audience) {
            $ids[] = DB::table('vz_mail')->insertGetId([
                'source'=>$source, 'record_id'=>$id, 'audience'=>$audience,
                'state'=>'pending', 'created_at'=>now(), 'updated_at'=>now(),
            ]);
        }
        app()->terminating(static function () use ($ids) {
            foreach ($ids as $id) self::send($id);
        });
    }

    public static function send(int $id): void
    {
        $claimed = DB::table('vz_mail')->where('id',$id)
            ->where(function($q){
                $q->whereIn('state',['pending','failed'])->orWhere(function($q){
                    $q->where('state','sending')->where('updated_at','<',now()->subMinutes(10));
                });
            })->update(['state'=>'sending','updated_at'=>now(),'attempts'=>DB::raw('attempts + 1')]);
        if (!$claimed) return;
        try {
            $row = DB::table('vz_mail')->find($id);
            $job = $row->source === 'application';
            $record = DB::table($job?'job_applications':'enquiries')->find($row->record_id);
            if (!$record) throw new \RuntimeException('Missing submission');
            $kind = $job ? 'Job application' : ($record->kind==='Demo'?'Demo request':'Contact enquiry');
            $reference = ($job?'J':'E').'-'.$row->record_id;
            $company = config('vz_forms.inbox');
            $companyMail = $row->audience === 'company';
            $recipient = $companyMail ? $company : $record->email;
            $reply = $companyMail ? $record->email : $company;
            $topic = $job ? $record->position : $record->topic;
            $name = $job ? $record->fullname : $record->name;
            $path = $job ? '/admin/applications' : '/admin/inbox/'.$record->id;
            $subject = ($companyMail?'New ':'Received: ').$kind.' ['.$reference.'] | Vibezen Technology';
            if ($companyMail) {
                $text = implode("\n",[
                    "$kind  $reference","Name: $name","Email: ".$record->email,
                    "Phone: ".($record->phone??'—'),"Topic: $topic",
                    $job?'Portfolio: '.($record->portfolio??'—'):'',
                    "Message: ".($job?($record->note??''):($record->message??'')),
                    '', 'Review in the dashboard: '.rtrim(config('app.url'),'/').$path,
                ]);
            } else {
                // Never forward free-form user content or a CV to an unverified address.
                $text = "Hello,\n\nThank you for contacting Vibezen Technology.\n";
                $text .= match ($kind) {
                    'Job application'=>'We received your application. Our hiring team will review it.',
                    'Demo request'=>'We received your demo request. Our team will contact you to arrange a walkthrough.',
                    default=>'We received your enquiry. Our team will review it and follow up.',
                };
                $text .= "\n\nReference: $reference\nIf you did not submit this form, no action is needed.\n\nVibezen Technology\ninfo@vibezentechnology.com";
            }
            $smtp = config('vz_forms.smtp');
            if (!$smtp['host'] || !config('vz_forms.from') || !$recipient || !$reply) {
                throw new \RuntimeException('Missing mail configuration');
            }
            config(['mail.mailers.vz_forms'=>$smtp]);
            $sent = Mail::mailer('vz_forms')->raw($text, static function($message) use ($recipient,$reply,$subject){
                $message->from(config('vz_forms.from'),'Vibezen Technology')
                    ->to($recipient)->replyTo($reply)->subject($subject);
            });
            if (!$sent) throw new \RuntimeException('Mail cancelled');
            DB::table('vz_mail')->where('id',$id)->update(['state'=>'sent','updated_at'=>now()]);
        } catch (\Throwable $e) {
            DB::table('vz_mail')->where('id',$id)->update(['state'=>'failed','updated_at'=>now()]);
            Log::warning('Form email failed',['outbox_id'=>$id,'exception'=>get_class($e)]);
        }
    }
}
