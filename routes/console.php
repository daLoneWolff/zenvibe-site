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

    $file = $this->option('file');
    if ($file) {
        if (!is_file($file)) {
            $this->error("File not found: {$file}");
            return 1;
        }
        $chunks = $rag->indexFile($file, $this->option('title') ?: null);
        $this->info("Indexed {$file} ({$chunks} chunks).");
        return 0;
    }

    $cmsChunks = $rag->indexCmsPages();
    $this->info("Indexed live CMS pages ({$cmsChunks} chunks).");

    $docsDir = storage_path('app/chatbot-docs');
    if (is_dir($docsDir)) {
        foreach (glob($docsDir . '/*.{pdf,docx,txt,md}', GLOB_BRACE) ?: [] as $doc) {
            $c = $rag->indexFile($doc);
            $this->info('Indexed ' . basename($doc) . " ({$c} chunks).");
        }
    }

    return 0;
})->purpose('Index CMS pages and company documents (.pdf/.docx/.txt/.md) into the RAG chatbot');
