<?php
use Illuminate\Support\Facades\Artisan;
use App\Models\User;

Artisan::command('vibezen:admin {email} {--name=Administrator} {--reset}',function(){
 $email=strtolower(trim($this->argument('email')));
 if(!filter_var($email,FILTER_VALIDATE_EMAIL))return $this->error('Enter a valid email.');
 $account=User::firstOrNew(['email'=>$email]);
 if($account->exists && !$this->option('reset'))return $this->error('Already registered. Use --reset to replace its password.');
 $password=$this->secret('New password (12–72 bytes)');
 if(strlen($password)<12||strlen($password)>72||$password!==$this->secret('Repeat password')){
  $this->error('Passwords must match and have 12–72 bytes.');return 1;
 }
 $account->name=$this->option('name');
 $account->password=Hash::make($password);
 $account->save();
 $this->info('Administrator saved.');
})->purpose('Create an administrator or reset a password from a trusted terminal');

Artisan::command('chatbot:index {--file= : Optional path to a .pdf, .docx, .txt, or .md file to index} {--title= : Optional document title}', function () {
    /** @var \App\Services\Chatbot\RagService $rag */
    $rag = app(\App\Services\Chatbot\RagService::class);
    if (!$rag->isConfigured()) {
        $this->error('GEMINI_API_KEY is not set in .env.');
        return 1;
    }

    $library=app(\App\Services\Chatbot\LibraryIndex::class);
    if($file=$this->option('file')){
        $count=$library->file($file,$this->option('title')?:null);
        $this->info("Indexed {$file} ({$count} chunks).");
        return 0;
    }
    foreach($library->sources() as $source){
        $n=$library->one($source);
        $this->info("Indexed {$source['label']} ({$n} chunks).");
    }
    $library->cleanCms();
    return 0;
})->purpose('Index CMS pages and company documents (.pdf/.docx/.txt/.md) into the RAG chatbot');
