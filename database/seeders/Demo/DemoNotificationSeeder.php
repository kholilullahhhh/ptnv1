<?php

namespace Database\Seeders\Demo;

use App\Models\Contract;
use App\Models\Offer;
use App\Models\Payment;
use App\Models\User;
use App\Notifications\SimpleDbNotification;
use Illuminate\Database\Seeder;

class DemoNotificationSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['admin','farmer','kelompok','collector','cooperative','exporter'];
        foreach ($roles as $role) {
            $users = DemoUserSeeder::usersByRole($role);
            foreach ($users->take(2) as $u) {
                $exists = $u->notifications()->where('data->title', '[DEMO] Selamat datang di COFTRACE')->exists();
                if (! $exists) {
                    $u->notify(new SimpleDbNotification('[DEMO] Selamat datang di COFTRACE', 'Data demo siap digunakan untuk pengujian role ' . $role . '.', ['demo' => true]));
                }
            }
        }

        $offer = Offer::where('code', 'like', 'DEMO-OFR-%')->where('status', 'pending')->first();
        if ($offer) {
            $receiver = User::find($offer->receiver_id);
            if ($receiver && ! $receiver->notifications()->where('data->message', 'like', '%' . $offer->code . '%')->exists()) {
                $receiver->notify(new SimpleDbNotification('[DEMO] Penawaran menunggu', 'Penawaran ' . $offer->code . ' menunggu respons Anda.', ['offer_id' => $offer->id]));
            }
        }

        $payment = Payment::where('code', 'like', 'DEMO-PAY-%')->where('status', 'pending')->first();
        if ($payment) {
            $payee = User::find($payment->payee_id);
            if ($payee && ! $payee->notifications()->where('data->message', 'like', '%' . $payment->code . '%')->exists()) {
                $payee->notify(new SimpleDbNotification('[DEMO] Pembayaran perlu konfirmasi', 'Pembayaran ' . $payment->code . ' menunggu konfirmasi.', ['payment_id' => $payment->id]));
            }
        }

        $contract = Contract::where('code', 'like', 'DEMO-CTR-%')->where('status', 'active')->first();
        if ($contract) {
            $buyer = User::find($contract->buyer_id);
            if ($buyer && ! $buyer->notifications()->where('data->message', 'like', '%' . $contract->code . '%')->exists()) {
                $buyer->notify(new SimpleDbNotification('[DEMO] Kontrak aktif', 'Kontrak ' . $contract->code . ' aktif dan siap dipantau.', ['contract_id' => $contract->id]));
            }
        }
    }
}
