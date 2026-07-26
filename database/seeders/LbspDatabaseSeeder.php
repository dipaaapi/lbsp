<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class LbspDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Default Admin User
        $admin = User::create([
            'name' => 'Barangay Admin',
            'email' => 'admin@lbsp.gov.ph',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'purok_zone' => 'Purok 1',
            'contact_number' => '09123456789',
            'resident_type' => 'owner',
            'is_verified' => true,
        ]);

        // 2. Create Default Barangay Staff / Secretary
        $staff = User::create([
            'name' => 'Barangay Secretary',
            'email' => 'staff@lbsp.gov.ph',
            'password' => Hash::make('password123'),
            'role' => 'staff',
            'purok_zone' => 'Purok 1',
            'contact_number' => '09123456788',
            'resident_type' => 'owner',
            'is_verified' => true,
        ]);

        // 3. Create Sample Resident (Landlord)
        $landlord = User::create([
            'name' => 'Juan Dela Cruz (Landlord)',
            'email' => 'juan@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'resident',
            'purok_zone' => 'Purok 2',
            'contact_number' => '09170001111',
            'resident_type' => 'owner',
            'is_verified' => true,
        ]);

        // 4. Create Sample Resident (Tenant)
        User::create([
            'name' => 'Pedro Penduko (Tenant)',
            'email' => 'pedro@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'resident',
            'purok_zone' => 'Purok 2',
            'contact_number' => '09170002222',
            'resident_type' => 'tenant',
            'landlord_id' => $landlord->id,
            'is_verified' => false,
        ]);

        // 5. Create Sample Announcements / Community Posts
        DB::table('community_posts')->insert([
            [
                'author_id' => $admin->id,
                'title' => 'Maligayang Pagdating sa Local Barangay Service Portal',
                'content' => 'Maaari na kayong mag-request ng Barangay Clearance at Indigency online sa ating bagong portal.',
                'category' => 'announcement',
                'is_pinned' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'author_id' => $staff->id,
                'title' => 'Palarong Pambarangay 2026',
                'content' => 'Mag-uumpisa na ang taunang Inter-Purok Basketball League ngayong darating na Sabado.',
                'category' => 'announcement',
                'is_pinned' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 6. Seed SDG Outreach Programs
        DB::table('sdg_outreaches')->insert([
            [
                'sdg_number' => 'SDG 2',
                'sdg_title' => 'Zero Hunger',
                'project_name' => 'Barangay Feeding Program & Urban Gardening',
                'description' => 'Lugawan at pamamahagi ng seedlings para sa mga pamilya sa Purok 3 at 4.',
                'event_date' => '2026-08-10',
                'location' => 'Barangay Covered Court',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'sdg_number' => 'SDG 3',
                'sdg_title' => 'Good Health and Well-being',
                'project_name' => 'Bayanihan Medical & Dental Mission',
                'description' => 'Libreng check-up, konsultasyon, at pamimigay ng gamot para sa mga senior citizens.',
                'event_date' => '2026-08-15',
                'location' => 'Barangay Health Center',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 7. Seed Previous & Incumbent Barangay Chairmans
        DB::table('barangay_chairmans')->insert([
            [
                'full_name' => 'Hon. Roberto "Ka Berting" Santos',
                'term_years' => '2023 - Present',
                'achievements' => 'Digitalization ng Barangay Services, Flood Control System Infrastructure',
                'photo_path' => null,
                'is_incumbent' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'full_name' => 'Hon. Eduardo M. Cabrera',
                'term_years' => '2018 - 2023',
                'achievements' => 'Pagtatayo ng Multi-Purpose Hall at Barangay Outpost',
                'photo_path' => null,
                'is_incumbent' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 8. Seed Public Contacts & Community Services Directory
        DB::table('community_services')->insert([
            [
                'service_name' => 'Barangay Emergency Hotline (BPAT / TANOD)',
                'category' => 'emergency',
                'contact_person' => 'Chief Tanod Ramirez',
                'contact_number' => '0919-123-4567',
                'operating_hours' => '24/7',
                'address_location' => 'Barangay Hall Hallway Desk',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_name' => 'Barangay Health Center Desk',
                'category' => 'health',
                'contact_person' => 'Nurse Maria Cruz',
                'contact_number' => '0918-987-6543',
                'operating_hours' => '8:00 AM - 5:00 PM (Mon-Fri)',
                'address_location' => 'Health Center Bldg, Purok 1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_name' => 'BFP Local Fire Sub-Station',
                'category' => 'fire',
                'contact_person' => 'SFO1 Dela Rosa',
                'contact_number' => '(054) 881-2345',
                'operating_hours' => '24/7',
                'address_location' => 'Municipal Compound',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
