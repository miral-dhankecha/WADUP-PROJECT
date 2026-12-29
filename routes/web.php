<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,SiteController};
use App\Http\Controllers\Admin\{DashboardController,MenuController,StaffController,HolidayController,LeaveApprovalController,ReportController};
use App\Http\Controllers\Reception\{HomeController,OrderController,ChargingController,ComplaintController,LoyaltyController};
use App\Http\Controllers\Kitchen\QueueController;
use App\Http\Controllers\Staff\LeaveController;
use App\Http\Middleware\Role;

// ---- Public website & authentication
Route::get('/',[SiteController::class,'index']);
Route::match(['get','post'],'/login',[AuthController::class,'login'])->name('login')->middleware('throttle:10,1');
Route::get('/reset/{emp}',[AuthController::class,'reset'])->name('reset')->middleware('signed');Route::post('/reset/{emp}',[AuthController::class,'reset'])->middleware('signed');
Route::get('/api/menu',fn()=>\App\Models\MenuItem::where('available',true)->get(['name','category','price','description']));
Route::match(['get','post'],'/forgot',[AuthController::class,'forgot'])->middleware('throttle:5,1');
Route::post('/logout',[AuthController::class,'logout']);

// ---- Every staff member (leave + attendance)
Route::middleware(Role::class)->prefix('staff')->group(function(){
 Route::get('leave',[LeaveController::class,'index']);Route::post('leave',[LeaveController::class,'store']);
 Route::post('leave/{leave}/cancel',[LeaveController::class,'cancel']);Route::post('checkin',[LeaveController::class,'checkin']);});

// ---- Admin portal
Route::middleware(Role::class.':admin')->prefix('admin')->group(function(){
 Route::get('/',[DashboardController::class,'index']);
 Route::resource('menu',MenuController::class)->except('show');
 Route::get('menu-trash',[MenuController::class,'trash']);Route::post('menu-restore/{id}',[MenuController::class,'restore']);Route::get('menu-export',[MenuController::class,'export']);Route::post('categories',[MenuController::class,'addCategory']);
 Route::get('staff',[StaffController::class,'index']);Route::post('staff',[StaffController::class,'store']);Route::post('staff/{employee}/toggle',[StaffController::class,'toggle']);
 Route::get('leaves',[LeaveApprovalController::class,'index']);Route::post('leaves/{leave}/approve',[LeaveApprovalController::class,'approve']);Route::post('leaves/{leave}/reject',[LeaveApprovalController::class,'reject']);
 Route::get('categories',[ReportController::class,'categories']);Route::get('offers',[ReportController::class,'offers']);Route::get('reports',[ReportController::class,'reports']);
 Route::get('holidays',[HolidayController::class,'index']);Route::post('holidays',[HolidayController::class,'store']);Route::delete('holidays/{holiday}',[HolidayController::class,'destroy']);});

// ---- Reception portal (admin can open it too)
Route::middleware(Role::class.':reception,admin')->prefix('reception')->group(function(){
 Route::get('/',[HomeController::class,'index']);
 Route::get('pos',[OrderController::class,'pos']);Route::post('pos',[OrderController::class,'store']);
 Route::get('orders',[OrderController::class,'index']);Route::post('orders/{order}/served',[OrderController::class,'serve']);Route::post('orders/{order}/pay',[OrderController::class,'pay']);
 Route::get('orders/{order}/bill',fn(\App\Models\Order $order)=>view('reception.bill',['o'=>$order->load('items')]));
 Route::get('charging',[ChargingController::class,'index']);Route::post('charging',[ChargingController::class,'start']);
 Route::post('charging/{charge}/finish',[ChargingController::class,'finish']);Route::post('charging/{charge}/pay',[ChargingController::class,'pay']);
 Route::get('complaints',[ComplaintController::class,'index']);Route::post('complaints',[ComplaintController::class,'store']);Route::post('complaints/{complaint}',[ComplaintController::class,'update']);
 Route::get('loyalty',[LoyaltyController::class,'index']);Route::post('loyalty',[LoyaltyController::class,'store']);
 Route::get('loyalty/{customer}/card',[LoyaltyController::class,'card']);Route::post('loyalty/{customer}/stamp',[LoyaltyController::class,'stamp']);Route::post('loyalty/{customer}/redeem',[LoyaltyController::class,'redeem']);
 Route::delete('loyalty/{customer}',[LoyaltyController::class,'destroy'])->middleware(Role::class.':admin');});

// ---- Kitchen portals (each chef sees only their own station; admin can view all)
Route::middleware(Role::class.':chef,admin')->prefix('kitchen')->group(function(){
 Route::get('/',[QueueController::class,'index']);Route::post('items/{item}/{action}',[QueueController::class,'update'])->whereIn('action',['start','ready']);});
