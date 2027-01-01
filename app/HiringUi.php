<?php
namespace App;
use App\Models\{Page,Studio};

final class HiringUi {
    public static function compose(string $html,Page $page,array $prefs):string {
        $path=trim($page->path,'/');
        $assets='<link rel="preload" href="/vz7/ui.css" as="style"><script defer src="/vz7/ui.js"></script>';
        $html=str_replace('</head>',$assets.'</head>',$html);
        if(in_array($path,['careers','our-team'],true)){
            $content=view('vz7.'.$path,['prefs'=>$prefs])->render();
            $html=preg_replace_callback('~<div data-vz-page="(?:careers|our-team)"></div>~',fn()=>$content,$html,1);
        }
        $socials=Studio::items('social')->map(fn($s)=>$s->data);
        $footer=view('vz7.footer',['brand'=>$prefs,'socials'=>$socials])->render();
        return preg_replace_callback('~<footer\b[^>]*>.*?</footer>~is',fn()=>$footer,$html,1);
    }
}
