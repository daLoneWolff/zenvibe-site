<?php
namespace App\Models;
class Enquiry extends \Illuminate\Database\Eloquent\Model {
 protected $guarded=[];
 const STATES=['New','Contacted','Follow-up','Scheduled','Converted','Closed','Spam'];
}
