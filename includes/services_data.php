<?php
declare(strict_types=1);

function get_clinic_services(): array
{
    return [
        [
            'id'         => 'dental',
            'icon'       => 'fa-solid fa-tooth',
            'icon_cls'   => 'bg-blue-50 text-royal group-hover:bg-royal group-hover:text-white',
            'title_bn'   => 'ডেন্টাল কেয়ার ও অর্থোডন্টিক্স',
            'title_en'   => 'Dental Care & Orthodontics',
            'desc_bn'    => 'বড়-ছোট সকলের দাঁত ও মুখের নিয়মিত যাবতীয় চিকিৎসা; বাঁকা-তেড়া, উঁচু-নিচু ও ফাঁকা দাঁতের ব্রেসেস/ক্লিপ চিকিৎসা।',
            'desc_en'    => 'Complete dental care for children and adults; orthodontic braces and alignment for crooked, protruding, or gapped teeth.',
            'tags_bn'    => ['বাঁকা দাঁত সোজা করা', 'রুট ক্যানেল ও ফিলিং', 'স্কেলিং ও পলিশিং'],
            'tags_en'    => ['Braces & Alignment', 'Root Canal & Filling', 'Scaling & Polishing'],
        ],
        [
            'id'         => 'opg',
            'icon'       => 'fa-solid fa-x-ray',
            'icon_cls'   => 'bg-blue-50 text-royal group-hover:bg-royal group-hover:text-white',
            'title_bn'   => 'দাঁতের ডিজিটাল এক্স-রে (OPG)',
            'title_en'   => 'Digital Dental & OPG X-Ray',
            'desc_bn'    => 'নিখুঁত রোগ নির্ণয়ের জন্য আধুনিক OPG ও ডিজিটাল ডেন্টাল এক্স-রে সুবিধা।',
            'desc_en'    => 'Modern panoramic OPG and digital dental X-ray imaging for accurate diagnosis.',
            'tags_bn'    => ['পূর্ণ চোয়াল OPG এক্স-রে', 'ডিজিটাল রিপোর্ট', 'দ্রুত পরীক্ষা'],
            'tags_en'    => ['Full-Jaw OPG X-Ray', 'Digital Report', 'Fast Diagnostics'],
        ],
        [
            'id'         => 'oral',
            'icon'       => 'fa-solid fa-kit-medical',
            'icon_cls'   => 'bg-red-50 text-crimsonAccent group-hover:bg-crimsonAccent group-hover:text-white',
            'title_bn'   => 'জিহ্বা ও মুখের ক্যান্সার/ঘা চিকিৎসা',
            'title_en'   => 'Oral Ulcer & Cancer Care',
            'desc_bn'    => 'জিহ্বা, মাড়ি বা গালের ভেতরের অংশে দীর্ঘমেয়াদি ঘা বা মুখের ক্যান্সারের অপারেশন ও চিকিৎসা।',
            'desc_en'    => 'Specialized diagnosis, surgery, and care for persistent mouth, tongue, gum, or cheek ulcers and oral cancer.',
            'tags_bn'    => ['মুখের ঘা ও সিস্ট', 'বায়োপসি ও অপারেশন', 'মাড়ির রোগ'],
            'tags_en'    => ['Oral Ulcer & Cyst', 'Minor Oral Surgery', 'Gum Disease Care'],
        ],
        [
            'id'         => 'khatna',
            'icon'       => 'fa-solid fa-shield-halved',
            'icon_cls'   => 'bg-emerald-50 text-trustGreen group-hover:bg-trustGreen group-hover:text-white',
            'title_bn'   => 'সুন্নতে খতনা (মুসলমানি)',
            'title_en'   => 'Device Cosmetic Circumcision',
            'desc_bn'    => 'স্বাস্থ্যসম্মত, নিরাপদ, রক্তপাতবিহীন, ডিভাইস কসমেটিকস ও ব্যথামুক্ত সুন্নতে খতনা/মুসলমানি।',
            'desc_en'    => 'Hygienic, safe, bloodless, and painless modern device cosmetic circumcision.',
            'tags_bn'    => ['রক্তপাত ও ব্যথামুক্ত', 'ডিভাইস কসমেটিক', 'দ্রুত সুস্থতা'],
            'tags_en'    => ['Bloodless & Painless', 'Modern Device', 'Rapid Recovery'],
        ],
        [
            'id'         => 'gynecology',
            'icon'       => 'fa-solid fa-person-pregnant',
            'icon_cls'   => 'bg-blue-50 text-royal group-hover:bg-royal group-hover:text-white',
            'title_bn'   => 'গাইনি ও গর্ভধারণ সেবা',
            'title_en'   => 'Gynecology & Maternity Care',
            'desc_bn'    => 'মায়েদের গর্ভকালীন নিয়মিত চেকআপ এবং স্ত্রীরোগ সংক্রান্ত সকল চিকিৎসা ও পরামর্শ।',
            'desc_en'    => 'Regular antenatal checkups, maternal care, and comprehensive gynecological consultation.',
            'tags_bn'    => ['গর্ভকালীন চেকআপ', 'স্ত্রী রোগ পরামর্শ', 'নিরাপদ যত্ন'],
            'tags_en'    => ['Antenatal Checkup', 'Women\'s Health', 'Maternal Support'],
        ],
        [
            'id'         => 'general',
            'icon'       => 'fa-solid fa-stethoscope',
            'icon_cls'   => 'bg-emerald-50 text-trustGreen group-hover:bg-trustGreen group-hover:text-white',
            'title_bn'   => 'শিশু, মেডিসিন, ডায়াবেটিস ও চর্ম-যৌন',
            'title_en'   => 'Pediatrics, Medicine, Diabetes & Skin',
            'desc_bn'    => 'শিশু রোগ, জ্বর, ঠান্ডা, কাশি, হাঁপানি, ডায়াবেটিস, মেডিসিন এবং চর্ম ও যৌন রোগের নিয়মিত চিকিৎসা।',
            'desc_en'    => 'Regular care for pediatric fever/cough/asthma, diabetes management, general medicine, skin and sexual health.',
            'tags_bn'    => ['ডায়াবেটিস নিয়ন্ত্রণ', 'চর্ম ও যৌন রোগ', 'শিশু ও মেডিসিন'],
            'tags_en'    => ['Diabetes Care', 'Skin & Sexual Health', 'Child & Medicine'],
        ],
    ];
}

function get_time_slots(): array
{
    return [
        '10:00-13:00' => ['bn' => 'সকাল ১০:০০ – দুপুর ১:০০', 'en' => '10:00 AM – 1:00 PM', 'capacity' => 10],
        '16:00-19:00' => ['bn' => 'বিকাল ৪:০০ – সন্ধ্যা ৭:০০', 'en' => '4:00 PM – 7:00 PM', 'capacity' => 12],
        '19:00-22:00' => ['bn' => 'সন্ধ্যা ৭:০০ – রাত ১০:০০', 'en' => '7:00 PM – 10:00 PM', 'capacity' => 12],
    ];
}

function get_clinic_faqs(): array
{
    return [
        [
            'q_bn' => 'দাঁতের OPG এক্স-রে রিপোর্ট কি সাথে সাথেই পাওয়া যায়?',
            'q_en' => 'Is the OPG Dental X-Ray report delivered immediately?',
            'a_bn' => 'হ্যাঁ, আমাদের ক্লিনিকে আধুনিক ডিজিটাল OPG এক্স-রে মেশিন রয়েছে, যার মাধ্যমে মাত্র কয়েক মিনিটের মধ্যেই নিখুঁত রিপোর্ট পাওয়া যায়।',
            'a_en' => 'Yes, our clinic features a modern digital OPG X-ray unit providing crisp, accurate reports within minutes.',
        ],
        [
            'q_bn' => 'ডিভাইস কসমেটিক খতনার পর কি হাসপাতালে ভর্তি থাকতে হয়?',
            'q_en' => 'Does device cosmetic circumcision require hospital admission?',
            'a_bn' => 'না, এটি সম্পূর্ণ রক্তপাতবিহীন ও ব্যথামুক্ত আধুনিক প্রক্রিয়া। মাত্র ১৫–২০ মিনিটের মধ্যেই সম্পন্ন হয় এবং রোগী সাথে সাথেই বাসায় ফিরতে পারেন।',
            'a_en' => 'No admission is needed. It is a bloodless, painless 15–20 minute procedure and the patient returns home immediately.',
        ],
        [
            'q_bn' => 'বাঁকা বা ফাঁকা দাঁতের ব্রেসেস চিকিৎসায় কতদিন সময় লাগে?',
            'q_en' => 'How long does orthodontic braces alignment take?',
            'a_bn' => 'দাঁতের অবস্থানের ওপর নির্ভর করে সাধারণত ৬ মাস থেকে ১৮ মাসের মধ্যে বাঁকা বা উঁচু-নিচু দাঁত সুন্দরভাবে সোজা হয়ে আসে।',
            'a_en' => 'Depending on tooth alignment, orthodontic treatment typically achieves full alignment in 6 to 18 months.',
        ],
    ];
}
