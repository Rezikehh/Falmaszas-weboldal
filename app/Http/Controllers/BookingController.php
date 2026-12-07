<?php
namespace App\Http\Controllers;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
class BookingController extends Controller {
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['name'=>['required','string','max:100'],'email'=>['required','email','max:150'],'phone'=>['nullable','string','max:30'],'visit_date'=>['required','date','after_or_equal:today'],'visit_time'=>['required','date_format:H:i'],'guests'=>['required','integer','min:1','max:12'],'message'=>['nullable','string','max:1000']]);
  Booking::create($data);
  return back()->with('success','Köszönjük! A foglalási igényed rögzítettük, hamarosan visszajelzünk.');
 }
}
