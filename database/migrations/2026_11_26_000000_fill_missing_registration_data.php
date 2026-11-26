<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Fill the supplied registration values without replacing existing data.
     */
    public function up(): void
    {
        if (! Schema::hasTable('registrations')) {
            return;
        }

        $registrations = [
            3133 => ['name' => 'Alishba Ubaid', 'user_id' => 77, 'registration_number' => 'CIFSD06-1224-01', 'primary_contact' => '03035921117', 'guardian_name' => 'M Ubaid', 'guardian_contact' => 'NA', 'cnic' => '9040301941857', 'email' => 'nadiasheikh00@gmail.com', 'address' => 'P 528 D Naumat colony no 1 FSD', 'dob' => '2007-10-06', 'gender' => 'Female', 'education' => 'NA', 'remarks' => 'C4 admission', 'created_at' => '2024-12-13 07:23:04', 'updated_at' => '2025-01-01 10:35:06', 'campus_id' => 20, 'lead_id' => 9601, 'status' => 'Enrolled'],
            3134 => ['name' => 'Hira Shafique', 'user_id' => 77, 'registration_number' => 'CIFSD06-1224-02', 'primary_contact' => '03236601699', 'guardian_name' => 'Muhammad Ashraf', 'guardian_contact' => '03417827802', 'cnic' => '3740534884354', 'email' => 'nabeela.ashraf@gmail.com', 'address' => 'GulistaN colony fsd', 'dob' => '2005-06-05', 'gender' => 'Male', 'education' => 'NA', 'remarks' => 'Akti Student', 'created_at' => '2024-12-13 11:25:56', 'updated_at' => '2024-12-13 11:36:50', 'campus_id' => 20, 'lead_id' => 9605, 'status' => 'Enrolled'],
            3135 => ['name' => 'Muhammad Faizan', 'user_id' => 77, 'registration_number' => 'CIFSD06-1224-03', 'primary_contact' => '03428334129', 'guardian_name' => 'Muhammad Ashraf', 'guardian_contact' => '03428334129', 'cnic' => '3310075926587', 'email' => 'nabeela.ashraf@gmail.com', 'address' => 'Gulistan colony fsd', 'dob' => '2006-06-05', 'gender' => 'Male', 'education' => 'NA', 'remarks' => 'Akti student', 'created_at' => '2024-12-13 11:38:34', 'updated_at' => '2024-12-13 11:39:25', 'campus_id' => 20, 'lead_id' => 9620, 'status' => 'Enrolled'],
            3136 => ['name' => 'Muhammad Ramzan', 'user_id' => 77, 'registration_number' => 'CIFSD06-1224-04', 'primary_contact' => '03001057115', 'guardian_name' => 'Arif Ali', 'guardian_contact' => '03001057115', 'cnic' => '3310380488417', 'email' => 'themuhammadramzan@gmail.com', 'address' => 'Rao Khan FSD', 'dob' => '2003-08-25', 'gender' => 'Male', 'education' => 'NA', 'remarks' => 'Akti student', 'created_at' => '2024-12-13 11:43:59', 'updated_at' => '2024-12-13 11:48:40', 'campus_id' => 20, 'lead_id' => 9621, 'status' => 'Enrolled'],
            3137 => ['name' => 'Syed Hamza Bukhari', 'user_id' => 77, 'registration_number' => 'CIFSD06-1224-05', 'primary_contact' => '03068497100', 'guardian_name' => 'Arshad Hussain shah', 'guardian_contact' => '03126688040', 'cnic' => '3310438885849', 'email' => 'hamza.syed394@gmail.com', 'address' => 'Housing colony jaranwala', 'dob' => '2002-04-30', 'gender' => 'Male', 'education' => 'fsc', 'remarks' => 'Akti student', 'created_at' => '2024-12-13 11:51:12', 'updated_at' => '2024-12-13 11:51:48', 'campus_id' => 20, 'lead_id' => 9623, 'status' => 'Enrolled'],
            3138 => ['name' => 'Sadia Waheed', 'user_id' => 77, 'registration_number' => 'CIFSD06-1224-06', 'primary_contact' => '03478493083', 'guardian_name' => 'Junaid Shahid', 'guardian_contact' => '03478493081', 'cnic' => '3610108833624', 'email' => 'sadiawaheed0@gmail.com', 'address' => 'jahania khanewal', 'dob' => '2000-01-10', 'gender' => 'Male', 'education' => 'NA', 'remarks' => '03478493081 num change', 'created_at' => '2024-12-13 11:54:29', 'updated_at' => '2024-12-13 11:55:35', 'campus_id' => 20, 'lead_id' => 9624, 'status' => 'Enrolled'],
            3139 => ['name' => 'Sufyan Asif', 'user_id' => 77, 'registration_number' => 'CIFSD06-1224-07', 'primary_contact' => '03081056276', 'guardian_name' => 'Asif mehmood', 'guardian_contact' => '03081056276', 'cnic' => '3310411136225', 'email' => 'sufyanasif@gmail.com', 'address' => 'nayab colony', 'dob' => '1988-03-18', 'gender' => 'Male', 'education' => 'bsc', 'remarks' => 'Akti student', 'created_at' => '2024-12-13 11:57:25', 'updated_at' => '2024-12-13 11:58:10', 'campus_id' => 20, 'lead_id' => 9626, 'status' => 'Enrolled'],
            3140 => ['name' => 'Savera', 'user_id' => 77, 'registration_number' => 'CIFSD06-1224-08', 'primary_contact' => '03337119382', 'guardian_name' => 'Faraz ahmed', 'guardian_contact' => '03337119382', 'cnic' => '4180205967994', 'email' => 'savera.memon07@gmail.com', 'address' => 'Madina town fsd', 'dob' => '1999-10-30', 'gender' => 'Female', 'education' => 'Bachelor', 'remarks' => 'akti student', 'created_at' => '2024-12-13 12:00:05', 'updated_at' => '2024-12-13 12:01:41', 'campus_id' => 20, 'lead_id' => 9627, 'status' => 'Enrolled'],
            3141 => ['name' => 'Zaid Akram', 'user_id' => 80, 'registration_number' => 'CIFSD06-1224-08-2', 'primary_contact' => '03271887000', 'guardian_name' => 'M. Akram', 'guardian_contact' => '03072971987', 'cnic' => '3550302135479', 'email' => 'zaidakram20@gmail.com', 'address' => 'Sangla hill', 'dob' => '2005-08-14', 'gender' => 'Male', 'education' => 'BS', 'remarks' => 'done', 'created_at' => '2024-12-13 12:01:57', 'updated_at' => '2024-12-14 07:01:12', 'campus_id' => 20, 'lead_id' => 9625, 'status' => 'Enrolled'],
            3142 => ['name' => 'Samiullah', 'user_id' => 77, 'registration_number' => 'CIFSD06-1224-09', 'primary_contact' => '03294258610', 'guardian_name' => 'Maqsood Ahmad', 'guardian_contact' => '03294258610', 'cnic' => '3310320172219', 'email' => 'bluelush504@gmail.com', 'address' => 'Jaranwala road', 'dob' => '2004-06-05', 'gender' => 'Male', 'education' => 'BA', 'remarks' => 'akti student', 'created_at' => '2024-12-13 12:03:52', 'updated_at' => '2024-12-13 12:04:39', 'campus_id' => 20, 'lead_id' => 9629, 'status' => 'Enrolled'],
            3143 => ['name' => 'Muzalfa', 'user_id' => 80, 'registration_number' => 'CIFSD06-1224-11', 'primary_contact' => '03284765682', 'guardian_name' => 'Mashooq Hussain', 'guardian_contact' => '03284765682', 'cnic' => '3330359357714', 'email' => 'muzalfahussain0@gmail.com', 'address' => 'Asaish Girls Hostel', 'dob' => '2003-12-13', 'gender' => 'Female', 'education' => 'BS', 'remarks' => 'Done', 'created_at' => '2024-12-13 12:06:04', 'updated_at' => '2024-12-14 07:54:03', 'campus_id' => 20, 'lead_id' => 9649, 'status' => 'Enrolled'],
            3144 => ['name' => 'Shaista', 'user_id' => 77, 'registration_number' => 'CIFSD06-1224-11-2', 'primary_contact' => '03354139225', 'guardian_name' => 'Adnan', 'guardian_contact' => '03118816172', 'cnic' => '3310243552496', 'email' => 'shaistaadnan8383449@gmail.com', 'address' => 'mirpur azad kashmir', 'dob' => '2000-12-11', 'gender' => 'Female', 'education' => 'Bachelor', 'remarks' => 'akti student', 'created_at' => '2024-12-13 12:07:24', 'updated_at' => '2024-12-13 12:08:21', 'campus_id' => 20, 'lead_id' => 9630, 'status' => 'Enrolled'],
            3145 => ['name' => 'Muhammad Shahid', 'user_id' => 64, 'registration_number' => 'CILHR02-1224-02', 'primary_contact' => '03296607692', 'guardian_name' => 'Irshad Pervaiz', 'guardian_contact' => '03296607692', 'cnic' => '3610446442655', 'email' => 'm.s572190701@gmail.com', 'address' => 'B Block johar town', 'dob' => '1998-12-09', 'gender' => 'Male', 'education' => 'Matrc', 'remarks' => 'enrolled in DM and SEO with AI', 'created_at' => '2024-12-13 12:10:18', 'updated_at' => '2025-01-09 13:06:21', 'campus_id' => 19, 'lead_id' => 9654, 'status' => 'Enrolled'],
            3146 => ['name' => 'Fatima Ijaz', 'user_id' => 80, 'registration_number' => 'CIFSD06-1224-13', 'primary_contact' => '03317699737', 'guardian_name' => 'Ijaz Nasir', 'guardian_contact' => '03009656681', 'cnic' => '3540330507362', 'email' => 'fatimaijaz083@gmail.com', 'address' => 'Imran road Khayaban colony No 2 Nisar house 566 madina town Faisalabad', 'dob' => '2005-01-12', 'gender' => 'Female', 'education' => 'BS', 'remarks' => 'Admission Done', 'created_at' => '2024-12-13 12:20:47', 'updated_at' => '2025-02-17 09:32:54', 'campus_id' => 20, 'lead_id' => 9648, 'status' => 'Enrolled'],
            3147 => ['name' => 'Tehreem Talib', 'user_id' => 80, 'registration_number' => 'CIFSD06-1224-14', 'primary_contact' => '03008514333', 'guardian_name' => 'Talib Hussain', 'guardian_contact' => '03007934933', 'cnic' => '3310452142206', 'email' => 'tehreemalvi0@gmail.com', 'address' => 'Chak # 229 R.B Makuana', 'dob' => '2005-10-07', 'gender' => 'Female', 'education' => 'B.A', 'remarks' => 'Admission Done', 'created_at' => '2024-12-13 12:27:12', 'updated_at' => '2024-12-14 07:51:22', 'campus_id' => 20, 'lead_id' => 9628, 'status' => 'Enrolled'],
            3148 => ['name' => 'Zoha Asif', 'user_id' => 80, 'registration_number' => 'CIFSD06-1224-15', 'primary_contact' => '03285682243', 'guardian_name' => 'Asif Zia', 'guardian_contact' => '03103114915', 'cnic' => '3310261070872', 'email' => 'zohaasif00@gmail.com', 'address' => 'P29, Garden colony Faisalabad', 'dob' => '2002-07-30', 'gender' => 'Female', 'education' => 'B.A', 'remarks' => 'Admission Done', 'created_at' => '2024-12-13 12:31:14', 'updated_at' => '2025-02-17 09:35:31', 'campus_id' => 20, 'lead_id' => 9647, 'status' => 'Enrolled'],
            3149 => ['name' => 'Hafsa Asim', 'user_id' => 51, 'registration_number' => 'CIFSD06-1224-16', 'primary_contact' => '03088502050', 'guardian_name' => 'Aism Ikram', 'guardian_contact' => '03088502050', 'cnic' => '3310266276354', 'email' => 'hafsaasim1997@gmail.com', 'address' => 'House # 24 street # 11 block x Madina Town Faisalabad', 'dob' => '2007-06-29', 'gender' => 'Female', 'education' => 'F.A', 'remarks' => 'Admission Done', 'created_at' => '2024-12-13 12:42:30', 'updated_at' => '2025-01-08 11:45:06', 'campus_id' => 20, 'lead_id' => 9645, 'status' => 'Enrolled'],
            3150 => ['name' => 'Hadi Nadeem', 'user_id' => 77, 'registration_number' => 'CIFSD06-1224-17', 'primary_contact' => '03099903248', 'guardian_name' => 'Nadeem ahmad', 'guardian_contact' => '03068666553', 'cnic' => '0000000000001', 'email' => 'mianhadi628@gmail.com', 'address' => 'Madina Town', 'dob' => '2005-07-18', 'gender' => 'Male', 'education' => 'Metric', 'remarks' => 'akti student', 'created_at' => '2024-12-13 12:47:04', 'updated_at' => '2024-12-13 12:48:01', 'campus_id' => 20, 'lead_id' => 9631, 'status' => 'Enrolled'],
            3151 => ['name' => 'Rayan Saeed', 'user_id' => 77, 'registration_number' => 'CIFSD06-1224-18', 'primary_contact' => '03397860222', 'guardian_name' => 'Saeed Amir Awan', 'guardian_contact' => '03357822007', 'cnic' => '3650162260121', 'email' => 'ryansaeedamir@gmail.com', 'address' => 'Eden valley', 'dob' => '2006-11-20', 'gender' => 'Male', 'education' => 'FA', 'remarks' => 'akti student', 'created_at' => '2024-12-13 12:52:07', 'updated_at' => '2024-12-13 12:54:54', 'campus_id' => 20, 'lead_id' => 9632, 'status' => 'Enrolled'],
            3152 => ['name' => 'Fariha Jamil', 'user_id' => 51, 'registration_number' => 'CIFSD06-1224-19', 'primary_contact' => '03306852770', 'guardian_name' => 'Amjad Jameel', 'guardian_contact' => '03346868055', 'cnic' => '3310258946578', 'email' => 'saadjameel20@gmail.com', 'address' => 'Faisalabad', 'dob' => '2000-11-21', 'gender' => 'Female', 'education' => 'F.A', 'remarks' => 'Admission Done', 'created_at' => '2024-12-13 12:56:14', 'updated_at' => '2024-12-14 07:55:33', 'campus_id' => 20, 'lead_id' => 9644, 'status' => 'Enrolled'],
            3153 => ['name' => 'M Ahsan zia `', 'user_id' => 77, 'registration_number' => 'CIFSD06-1224-19-2', 'primary_contact' => '03035891905', 'guardian_name' => 'Muhamamd Zia', 'guardian_contact' => '03035891905', 'cnic' => '0000000000022', 'email' => 'ahsanzia@gmail.com', 'address' => 'pindi bhatiyan', 'dob' => '1995-09-10', 'gender' => 'Male', 'education' => 'BA', 'remarks' => 'akti students', 'created_at' => '2024-12-13 12:56:40', 'updated_at' => '2024-12-13 12:57:39', 'campus_id' => 20, 'lead_id' => 9633, 'status' => 'Enrolled'],
            3154 => ['name' => 'Anas Afzal', 'user_id' => 77, 'registration_number' => 'CIFSD06-1224-21', 'primary_contact' => '03058664455', 'guardian_name' => 'Muhammad Afzal', 'guardian_contact' => '03058664455', 'cnic' => '3330111574289', 'email' => 'anasafzal@gmail.com', 'address' => 'Gojra', 'dob' => '2004-09-01', 'gender' => 'Male', 'education' => 'Bachelor', 'remarks' => 'akti fsd', 'created_at' => '2024-12-13 12:59:13', 'updated_at' => '2025-10-07 11:00:08', 'campus_id' => 20, 'lead_id' => 9634, 'status' => 'Enrolled'],
            3155 => ['name' => 'Mansoor-ur-Rehman', 'user_id' => 77, 'registration_number' => 'CIFSD06-1224-22', 'primary_contact' => '03154822933', 'guardian_name' => 'Muhammad Arshad', 'guardian_contact' => '03042804259', 'cnic' => '3330131122279', 'email' => 'mansoorur8713@gmail.com', 'address' => 'Gojra TTS', 'dob' => '2004-03-07', 'gender' => 'Male', 'education' => 'BA', 'remarks' => 'Akti student', 'created_at' => '2024-12-13 13:05:28', 'updated_at' => '2024-12-13 13:06:12', 'campus_id' => 20, 'lead_id' => 9635, 'status' => 'Enrolled'],
        ];

        $columns = array_flip(Schema::getColumnListing('registrations'));

        foreach ($registrations as $id => $registration) {
            $registration = array_intersect_key($registration, $columns);
            $existing = DB::table('registrations')->where('id', $id)->first();

            if ($existing === null) {
                DB::table('registrations')->insert(['id' => $id, ...$registration]);

                continue;
            }

            $updates = [];

            foreach ($registration as $column => $value) {
                $currentValue = $existing->{$column};

                if (($currentValue === null || $currentValue === '') && $value !== null && $value !== '') {
                    $updates[$column] = $value;
                }
            }

            if ($updates !== []) {
                DB::table('registrations')->where('id', $id)->update($updates);
            }
        }
    }

    /**
     * This data repair cannot be safely reversed because it preserves prior values.
     */
    public function down(): void
    {
        // Intentionally left blank.
    }
};
