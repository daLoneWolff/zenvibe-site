<?php
return [
 'key'=>env('GEMINI_API_KEY',''),
 'model'=>env('GEMINI_MODEL','gemini-3.5-flash-lite'),
 'embedding'=>env('GEMINI_EMBEDDING_MODEL','gemini-embedding-001')
];
