<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Accounts
        $ownerAdmin = User::create([
            'name' => 'Kingsly Bulong',
            'email' => 'bulongkingsly@gmail.com',
            'password' => Hash::make('admin123'),
        ]);
        $ownerAdmin->is_admin = true;
        $ownerAdmin->save();

        $admin = User::create([
            'name' => 'Aeron Admin',
            'email' => 'admin@aeron.test',
            'password' => Hash::make('password'),
        ]);
        $admin->is_admin = true;
        $admin->save();

        $staff = User::create([
            'name' => 'Alex Rivera',
            'email' => 'staff@aeron.test',
            'password' => Hash::make('password'),
        ]);

        $jamie = User::create([
            'name' => 'Jamie Santos',
            'email' => 'jamie@aeron.test',
            'password' => Hash::make('password'),
        ]);

        // Product Lines (Categories)
        $categories = collect([
            [
                'name' => 'Black Teo Transparent',
                'slug' => 'black-teo-transparent',
                'description' => '50K Puffs prefilled transparent pod with 650mAh battery, 20mL e-liquid, dual mesh coil, and Type-C charging across 12 bold flavors.',
            ],
            [
                'name' => 'Black Elite Pro',
                'slug' => 'black-elite-pro',
                'description' => '50,000 Puffs prefilled pod system featuring 20mL e-liquid, 30mg nicotine strength, and 10 signature fruit and dessert blends.',
            ],
            [
                'name' => 'XBLACK CLEAR Refillable v2',
                'slug' => 'xblack-clear-v2',
                'description' => '20mL clear smoked pod engineered with smooth mesh coil delivery, leak-resistant architecture, and strong magnetic fit.',
            ],
        ])->mapWithKeys(fn ($data) => [$data['slug'] => Category::create($data)]);

        // Suppliers
        $suppliers = collect([
            ['name' => 'Black Series PH Direct', 'contact_email' => 'orders@blackseries.ph', 'phone' => '+63 917 555 0101'],
            ['name' => 'XBlack Official Distribution', 'contact_email' => 'dispatch@xblack.ph', 'phone' => '+63 917 555 0102'],
            ['name' => 'Metro Pod Wholesale', 'contact_email' => 'wholesale@metropod.ph', 'phone' => '+63 917 555 0103'],
        ])->mapWithKeys(fn ($data) => [$data['name'] => Supplier::create($data)]);

        // Real Aeron Products & Flavors (15 flavor SKUs, all priced at ₱325.00)
        $productDefinitions = [
            // Black Teo Transparent (50K Puffs)
            ['owner' => $ownerAdmin, 'cat' => 'black-teo-transparent', 'sup' => 'Black Series PH Direct', 'sku' => 'BTEO-YKL-001', 'name' => 'Black Teo Transparent — Yakult', 'brand' => 'Black Teo', 'flavor' => 'Yakult (Bacteria Monster)', 'description' => '50K puffs prefilled transparent pod with 650mAh battery, 20mL e-liquid, dual mesh coil, and Type-C charging. Sweet probiotic yogurt chill.', 'price' => 325.00, 'stock' => 18],
            ['owner' => $ownerAdmin, 'cat' => 'black-teo-transparent', 'sup' => 'Black Series PH Direct', 'sku' => 'BTEO-WTM-002', 'name' => 'Black Teo Transparent — Watermelon', 'brand' => 'Black Teo', 'flavor' => 'Watermelon (Red Pulp)', 'description' => 'Crisp chilled red watermelon pulp inside the 50K puffs dual-mesh transparent pod chassis.', 'price' => 325.00, 'stock' => 14],
            ['owner' => $staff, 'cat' => 'black-teo-transparent', 'sup' => 'Black Series PH Direct', 'sku' => 'BTEO-MNG-003', 'name' => 'Black Teo Transparent — Mango', 'brand' => 'Black Teo', 'flavor' => 'Mango (Yellow Summer)', 'description' => 'Ripe golden Yellow Summer mango blend in a 20mL 50K puffs transparent pod.', 'price' => 325.00, 'stock' => 4],
            ['owner' => $staff, 'cat' => 'black-teo-transparent', 'sup' => 'Metro Pod Wholesale', 'sku' => 'BTEO-STR-004', 'name' => 'Black Teo Transparent — Strawberry', 'brand' => 'Black Teo', 'flavor' => 'Strawberry (Very Baguio)', 'description' => 'Fresh Very Baguio strawberry notes powered by a dual mesh coil and 650mAh Type-C battery.', 'price' => 325.00, 'stock' => 11],
            ['owner' => $jamie, 'cat' => 'black-teo-transparent', 'sup' => 'Black Series PH Direct', 'sku' => 'BTEO-LYC-005', 'name' => 'Black Teo Transparent — Lychee', 'brand' => 'Black Teo', 'flavor' => 'Lychee (Very Chill)', 'description' => 'Icy Very Chill lychee nectar engineered for long-lasting 50K puff consistency.', 'price' => 325.00, 'stock' => 9],

            // Black Elite Pro (50K Puffs)
            ['owner' => $ownerAdmin, 'cat' => 'black-elite-pro', 'sup' => 'Black Series PH Direct', 'sku' => 'BELT-GRP-001', 'name' => 'Black Elite Pro — Grapes', 'brand' => 'Black Elite', 'flavor' => 'Grapes', 'description' => '50K puffs prefilled pod (20mL, 30mg) with bold juicy purple grape flavor and smooth icy exhale.', 'price' => 325.00, 'stock' => 16],
            ['owner' => $ownerAdmin, 'cat' => 'black-elite-pro', 'sup' => 'Black Series PH Direct', 'sku' => 'BELT-MNG-002', 'name' => 'Black Elite Pro — Mango', 'brand' => 'Black Elite', 'flavor' => 'Mango', 'description' => 'Lush tropical mango 50K puffs Black Elite Pro prefilled pod with 20mL e-liquid capacity.', 'price' => 325.00, 'stock' => 12],
            ['owner' => $staff, 'cat' => 'black-elite-pro', 'sup' => 'Metro Pod Wholesale', 'sku' => 'BELT-MTC-003', 'name' => 'Black Elite Pro — Matcha', 'brand' => 'Black Elite', 'flavor' => 'Matcha', 'description' => 'Creamy Japanese matcha blend crafted in the signature 50K puffs Black Elite Pro cartridge.', 'price' => 325.00, 'stock' => 3],
            ['owner' => $jamie, 'cat' => 'black-elite-pro', 'sup' => 'Metro Pod Wholesale', 'sku' => 'BELT-CHS-004', 'name' => 'Black Elite Pro — Cheesecake', 'brand' => 'Black Elite', 'flavor' => 'Cheesecake', 'description' => 'Rich velvety cheesecake dessert profile delivering 50,000 smooth puffs.', 'price' => 325.00, 'stock' => 0],
            ['owner' => $staff, 'cat' => 'black-elite-pro', 'sup' => 'Black Series PH Direct', 'sku' => 'BELT-YKL-005', 'name' => 'Black Elite Pro — Yakult', 'brand' => 'Black Elite', 'flavor' => 'Yakult', 'description' => 'Sweet and tangy Yakult yogurt blend in a 20mL 30mg Black Elite Pro pod.', 'price' => 325.00, 'stock' => 10],

            // XBLACK CLEAR Refillable v2
            ['owner' => $ownerAdmin, 'cat' => 'xblack-clear-v2', 'sup' => 'XBlack Official Distribution', 'sku' => 'XBLK-MTC-001', 'name' => 'XBLACK CLEAR Refillable v2 — Matcha', 'brand' => 'XBLACK', 'flavor' => 'Matcha', 'description' => '20mL clear smoked pod with mesh coil smooth flavor, leak-resistant seal, and strong magnetic fit.', 'price' => 325.00, 'stock' => 15],
            ['owner' => $ownerAdmin, 'cat' => 'xblack-clear-v2', 'sup' => 'XBlack Official Distribution', 'sku' => 'XBLK-YKL-002', 'name' => 'XBLACK CLEAR Refillable v2 — Yakult', 'brand' => 'XBLACK', 'flavor' => 'Yakult', 'description' => 'Crystal-clear XBLACK v2 20mL pod infused with smooth chilled Yakult flavor.', 'price' => 325.00, 'stock' => 13],
            ['owner' => $staff, 'cat' => 'xblack-clear-v2', 'sup' => 'XBlack Official Distribution', 'sku' => 'XBLK-BCR-003', 'name' => 'XBLACK CLEAR Refillable v2 — Blackcurrant', 'brand' => 'XBLACK', 'flavor' => 'Blackcurrant', 'description' => 'Deep dark blackcurrant berries paired with XBLACK v2 leak-resistant mesh coil technology.', 'price' => 325.00, 'stock' => 4],
            ['owner' => $jamie, 'cat' => 'xblack-clear-v2', 'sup' => 'Metro Pod Wholesale', 'sku' => 'XBLK-WTM-004', 'name' => 'XBLACK CLEAR Refillable v2 — Watermelon', 'brand' => 'XBLACK', 'flavor' => 'Watermelon', 'description' => 'Refreshing sweet watermelon 20mL refillable v2 pod with strong magnetic lock.', 'price' => 325.00, 'stock' => 11],
            ['owner' => $jamie, 'cat' => 'xblack-clear-v2', 'sup' => 'XBlack Official Distribution', 'sku' => 'XBLK-LYC-005', 'name' => 'XBLACK CLEAR Refillable v2 — Lychee', 'brand' => 'XBLACK', 'flavor' => 'Lychee', 'description' => 'Crisp aromatic lychee flavor built for the XBLACK CLEAR v2 platform.', 'price' => 325.00, 'stock' => 8],
        ];

        $products = collect();
        foreach ($productDefinitions as $def) {
            $product = $def['owner']->products()->create([
                'category_id' => $categories[$def['cat']]->id,
                'supplier_id' => $suppliers[$def['sup']]->id,
                'sku' => $def['sku'],
                'name' => $def['name'],
                'brand' => $def['brand'],
                'flavor' => $def['flavor'],
                'description' => $def['description'],
                'price' => $def['price'],
                'stock' => $def['stock'],
            ]);

            $product->stockLogs()->create([
                'user_id' => $def['owner']->id,
                'change' => $def['stock'] > 0 ? $def['stock'] : 8,
                'stock_after' => $def['stock'] > 0 ? $def['stock'] : 8,
                'reason' => 'Initial October 2026 batch delivery',
            ]);

            if ($def['stock'] === 0) {
                $product->stockLogs()->create([
                    'user_id' => $staff->id,
                    'change' => -8,
                    'stock_after' => 0,
                    'reason' => 'Sold out during weekend drop',
                ]);
            }

            $products->put($def['sku'], $product);
        }

        // Extra realistic stock movements
        $products['BTEO-YKL-001']->adjustStock(-2, 'Instagram DM order pickup', $ownerAdmin->id);
        $products['BTEO-YKL-001']->adjustStock(6, 'Restock from Black Series PH', $ownerAdmin->id);
        $products['BELT-GRP-001']->adjustStock(-3, 'Walk-in bundle sale', $staff->id);
        $products['XBLK-MTC-001']->adjustStock(5, 'XBlack v2 batch restock', $ownerAdmin->id);
        $products['XBLK-BCR-003']->adjustStock(-2, 'Counter sale', $jamie->id);

        // 10 Orders + Many-to-Many pivot rows (order_product)
        $orderDefinitions = [
            ['owner' => $ownerAdmin, 'number' => 'ORD-2026-001', 'customer' => 'Marco Villanueva', 'status' => 'completed', 'notes' => 'Ordered via Instagram DM, paid GCash.', 'items' => [['BTEO-YKL-001', 2], ['BELT-GRP-001', 1]]],
            ['owner' => $staff, 'number' => 'ORD-2026-002', 'customer' => 'Bianca Mendoza', 'status' => 'completed', 'notes' => 'Mixed flavor pod bundle.', 'items' => [['XBLK-MTC-001', 1], ['BTEO-WTM-002', 2]]],
            ['owner' => $staff, 'number' => 'ORD-2026-003', 'customer' => 'Rafael Cruz', 'status' => 'pending', 'notes' => 'Reserved for 6 PM meetup.', 'items' => [['BELT-MNG-002', 2], ['XBLK-YKL-002', 1]]],
            ['owner' => $jamie, 'number' => 'ORD-2026-004', 'customer' => 'Chloe Bautista', 'status' => 'completed', 'notes' => 'Same-day Lalamove dispatch.', 'items' => [['BTEO-STR-004', 1], ['BELT-MTC-003', 1]]],
            ['owner' => $ownerAdmin, 'number' => 'ORD-2026-005', 'customer' => 'Daniel Soriano', 'status' => 'pending', 'notes' => 'Awaiting payment screenshot.', 'items' => [['XBLK-BCR-003', 2], ['BTEO-MNG-003', 1]]],
            ['owner' => $staff, 'number' => 'ORD-2026-006', 'customer' => 'Trisha Aquino', 'status' => 'completed', 'notes' => 'Repeat customer.', 'items' => [['BELT-YKL-005', 2], ['XBLK-WTM-004', 1]]],
            ['owner' => $jamie, 'number' => 'ORD-2026-007', 'customer' => 'Kevin Navarro', 'status' => 'cancelled', 'notes' => 'Switched flavor next week.', 'items' => [['BTEO-LYC-005', 2]]],
            ['owner' => $admin, 'number' => 'ORD-2026-008', 'customer' => 'Hannah Lim', 'status' => 'completed', 'notes' => '3-pod starter trio.', 'items' => [['BTEO-YKL-001', 1], ['BELT-GRP-001', 1], ['XBLK-MTC-001', 1]]],
            ['owner' => $staff, 'number' => 'ORD-2026-009', 'customer' => 'Paolo Reyes', 'status' => 'pending', 'notes' => 'Bulk flavor restock for friends.', 'items' => [['XBLK-LYC-005', 3], ['BELT-MNG-002', 2]]],
            ['owner' => $jamie, 'number' => 'ORD-2026-010', 'customer' => 'Sofia Gonzales', 'status' => 'completed', 'notes' => 'Express pickup.', 'items' => [['BTEO-WTM-002', 1], ['XBLK-YKL-002', 1]]],
        ];

        foreach ($orderDefinitions as $def) {
            $order = $def['owner']->orders()->create([
                'order_number' => $def['number'],
                'customer_name' => $def['customer'],
                'status' => $def['status'],
                'notes' => $def['notes'],
            ]);

            $pivotData = [];
            foreach ($def['items'] as [$sku, $qty]) {
                $prod = $products[$sku];
                $pivotData[$prod->id] = [
                    'quantity' => $qty,
                    'unit_price' => $prod->price,
                ];
            }

            $order->products()->attach($pivotData);
        }
    }
}
