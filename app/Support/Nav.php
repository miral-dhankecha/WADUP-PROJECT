<?php
namespace App\Support;
class Nav{public static function for(?string $role):array{
 $leave=['staff/leave'=>['🗓️','My Leave']];
 return match($role){
  'admin'=>['admin'=>['🏠','Dashboard'],'admin/menu'=>['🍽️','Menu Items'],'admin/staff'=>['👥','Staff & Chefs'],'admin/leaves'=>['✅','Leave Approvals'],'reception/orders'=>['🧾','Orders & Billing'],'kitchen'=>['👨‍🍳','Kitchen Stations'],'admin/categories'=>['🏷️','Categories'],'admin/offers'=>['🎁','Offers'],'admin/reports'=>['📈','Reports'],'reception/charging'=>['🔋','Charging Desk'],'reception/loyalty'=>['🎟️','Stamp Cards'],'reception/complaints'=>['🛡️','Complaints & CCTV'],'admin/holidays'=>['📅','Holiday List']]+$leave,
  'reception'=>['reception'=>['🏠','Reception Home'],'reception/pos'=>['🛎️','New Order (POS)'],'reception/orders'=>['🧾','Orders & Billing'],'reception/charging'=>['🔋','Charging Desk'],'reception/loyalty'=>['🎟️','Stamp Cards'],'reception/complaints'=>['🛡️','Complaints & CCTV']]+$leave,
  'chef'=>['kitchen'=>['👨‍🍳','My Kitchen Queue']]+$leave,
  default=>[]};}}
