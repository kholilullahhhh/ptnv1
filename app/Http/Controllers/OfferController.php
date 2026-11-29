<?php
namespace App\Http\Controllers;
use App\Models\CoffeeLot;
use App\Models\Offer;
use App\Models\User;
use App\Services\OfferService;
class OfferController extends Controller {
  public function __construct(protected OfferService $service) {}
  public function index() {
    $user = auth()->user(); $slug = $user->role->slug ?? '';
    $q = Offer::with(['offerer','receiver','lot','commodity'])->latest();
    if (!in_array($slug,['super-admin','admin'],true)) $q->where(fn($qq)=>$qq->where('offerer_id',$user->id)->orWhere('receiver_id',$user->id));
    $offers = $q->get();
    return view('pages.offers.index', compact('offers'));
  }
  public function create() {
    $lots = CoffeeLot::with(['owner','commodity','variety','grade'])->where('status','available')->where('remaining_kg','>',0)->get();
    $users = User::where('id','!=',auth()->id())->orderBy('name')->get();
    return view('pages.offers.create', compact('lots','users'));
  }
  public function store(\App\Http\Requests\OfferRequest $request) {
    $this->service->create($request->validated());
    return redirect()->route('offers.index')->with('success','Penawaran berhasil dibuat. Penawaran tidak mengubah stok sampai diterima.');
  }
  public function show(int $id) { $offer = Offer::with(['offerer','receiver','lot','commodity','variety','grade','transaction'])->findOrFail($id); $this->service->assertParty($offer); return view('pages.offers.show', compact('offer')); }
  public function accept(int $id) { $this->service->accept($id); return redirect()->route('offers.index')->with('success','Penawaran diterima dan transaksi/stok diperbarui.'); }
  public function reject(int $id) { $this->service->reject($id); return redirect()->route('offers.index')->with('success','Penawaran ditolak.'); }
  public function cancel(int $id) { $this->service->cancel($id); return redirect()->route('offers.index')->with('success','Penawaran dibatalkan.'); }
}
