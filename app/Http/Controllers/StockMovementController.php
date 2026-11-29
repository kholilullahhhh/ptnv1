<?php
namespace App\Http\Controllers;
use App\Models\StockMovement;
class StockMovementController extends Controller {
  public function index() {
    $user = auth()->user(); $slug = $user->role->slug ?? '';
    $q = StockMovement::with(['lot','fromOwner','toOwner','creator'])->latest('created_at');
    if (!in_array($slug,['super-admin','admin'],true)) {
      $q->where(fn($qq)=>$qq->where('from_owner_id',$user->id)->orWhere('to_owner_id',$user->id)->orWhereHas('lot', fn($l)=>$l->where('owner_id',$user->id)));
    }
    $movements = $q->limit(200)->get();
    return view('pages.stock.index', compact('movements'));
  }
}
