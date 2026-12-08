<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoffeePhase5MenuSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        DB::table('menus')->updateOrInsert(
            ['slug' => 'trading'],
            ['parent_id' => null, 'name' => 'Perdagangan', 'icon' => 'ri-exchange-line', 'path' => null, 'order_no' => 9, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now]
        );
        $parentId = DB::table('menus')->where('slug', 'trading')->value('id');
        $children = [
            ['slug' => 'offers.index', 'name' => 'Penawaran', 'path' => 'offers', 'icon' => 'ri-price-tag-3-line', 'order_no' => 1],
            ['slug' => 'transactions.index', 'name' => 'Transaksi', 'path' => 'transactions', 'icon' => 'ri-bill-line', 'order_no' => 2],
            ['slug' => 'stock.index', 'name' => 'Pergerakan Stok', 'path' => 'stock-movements', 'icon' => 'ri-stack-line', 'order_no' => 3],
            ['slug' => 'contracts.index', 'name' => 'Kontrak', 'path' => 'contracts', 'icon' => 'ri-file-text-line', 'order_no' => 4],
            ['slug' => 'payments.index', 'name' => 'Pembayaran', 'path' => 'payments', 'icon' => 'ri-bank-card-line', 'order_no' => 5],
        ];
        foreach ($children as $c) {
            DB::table('menus')->updateOrInsert(['slug' => $c['slug']], [
                'parent_id' => $parentId, 'name' => $c['name'], 'icon' => $c['icon'], 'path' => $c['path'],
                'order_no' => $c['order_no'], 'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        $roleIds = DB::table('roles')->pluck('id', 'slug');
        $menuIds = DB::table('menus')->pluck('id', 'slug');
        $grant = function (string $role, string $menu, array $p) use ($roleIds, $menuIds) {
            if (! $roleIds->has($role) || ! $menuIds->has($menu)) return;
            DB::table('role_menu')->updateOrInsert(['role_id' => $roleIds[$role], 'menu_id' => $menuIds[$menu]], [
                'can_create' => $p[0], 'can_read' => $p[1], 'can_update' => $p[2], 'can_delete' => $p[3], 'created_at' => now(), 'updated_at' => now(),
            ]);
        };
        $full=[true,true,true,true]; $read=[false,true,false,false]; $ru=[false,true,true,false]; $cru=[true,true,true,false];

        foreach (['super-admin','admin'] as $r) { $grant($r,'trading',$full); foreach (['offers.index','transactions.index','stock.index','contracts.index','payments.index'] as $m) $grant($r,$m,$full); }

        foreach (['farmer','kelompok','cooperative','exporter','buyer'] as $r) $grant($r,'trading',$read);

        // offers.index
        $grant('farmer','offers.index',$ru); // own + accept/reject handled in service; read/update grant
        $grant('kelompok','offers.index',$full);
        $grant('cooperative','offers.index',$full);
        $grant('exporter','offers.index',$read);
        $grant('buyer','offers.index',$ru); // pembeli menerima & merespons penawaran

        // transactions.index
        foreach (['farmer','kelompok','cooperative','exporter','buyer'] as $r) $grant($r,'transactions.index',$read);

        // stock.index
        $grant('kelompok','stock.index',$read);
        $grant('cooperative','stock.index',$read);

        // contracts.index
        $grant('kelompok','contracts.index',$read);
        $grant('cooperative','contracts.index',$ru);
        $grant('exporter','contracts.index',$full);
        $grant('buyer','contracts.index',$read);

        // payments.index
        foreach (['farmer','kelompok','cooperative','exporter','buyer'] as $r) $grant($r,'payments.index',$cru); // create own, read own, confirm handled as update
    }
}
