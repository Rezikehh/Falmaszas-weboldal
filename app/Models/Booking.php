<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Booking extends Model {
 protected $fillable=['name','email','phone','visit_date','visit_time','guests','message'];
 protected function casts(): array { return ['visit_date'=>'date']; }
}
