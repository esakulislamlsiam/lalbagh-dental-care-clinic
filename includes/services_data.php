<?php
declare(strict_types=1);

function get_clinic_services(): array
{
    return [
        [
            'id'       => 'dental',
            'num'      => '০১',
            'icon'     => 'fa-solid fa-tooth',
            'icon_cls' => 'bg-blue-50 text-navy',
            'title_bn' => 'ডেন্টাল কেয়ার ও বাঁকা দাঁতের ব্রেসেস',
            'title_en' => 'Dental Care & Orthodontics (Braces)',
            'desc_bn'  => 'বড়-ছোট সবার দাঁত ব্যথা, ফিলিং, রুট ক্যানেল, স্কেলিং এবং বাঁকা-তেড়া, উঁচু-নিচু ও ফাঁকা দাঁত ব্রেসেস বা ক্লিপ দিয়ে সোজা করার নিয়মিত চিকিৎসা।',
            'desc_en'  => 'Toothache relief, fillings, root canal, scaling, and orthodontic braces/clips to align crooked, protruding, or gapped teeth.',
            'tags_bn'  => ['বাঁকা দাঁত সোজা করা', 'রুট ক্যানেল ও ফিলিং', 'স্কেলিং'],
            'tags_en'  => ['Braces Alignment', 'Root Canal & Filling', 'Scaling'],
        ],
        [
            'id'       => 'opg',
            'num'      => '০২',
            'icon'     => 'fa-solid fa-x-ray',
            'icon_cls' => 'bg-blue-50 text-navy',
            'title_bn' => 'দাঁতের ডিজিটাল OPG এক্স-রে',
            'title_en' => 'Digital Dental & OPG X-Ray',
            'desc_bn'  => 'চিকিৎসা শুরুর আগে দাঁত ও চোয়ালের নিখুঁত অবস্থা দেখার জন্য ক্লিনিকেই আধুনিক ডিজিটাল OPG এক্স-রে করা হয়।',
            'desc_en'  => 'In-clinic modern digital panoramic OPG X-ray for fast, accurate jaw and tooth diagnosis.',
            'tags_bn'  => ['পূর্ণ চোয়াল OPG', 'তাৎক্ষণিক রিপোর্ট'],
            'tags_en'  => ['Full-Jaw OPG', 'Instant Report'],
        ],
        [
            'id'       => 'oral',
            'num'      => '০৩',
            'icon'     => 'fa-solid fa-kit-medical',
            'icon_cls' => 'bg-red-50 text-brickAlert',
            'title_bn' => 'জিহ্বা, মাড়ি ও মুখের ঘা/ক্যান্সার চিকিৎসা',
            'title_en' => 'Oral Ulcer, Gum & Cancer Surgery',
            'desc_bn'  => 'জিহ্বা, মাড়ি বা গালের ভেতরের অংশে দীর্ঘদিনের ঘা, টিউমার বা মুখের ক্যান্সারের পরীক্ষা, অপারেশন ও চিকিৎসা।',
            'desc_en'  => 'Specialized evaluation, minor surgery, and care for chronic tongue, gum, or cheek ulcers and oral cancer.',
            'tags_bn'  => ['মুখের ঘা', 'অপারেশন ও চিকিৎসা'],
            'tags_en'  => ['Oral Ulcer', 'Oral Surgery'],
        ],
        [
            'id'       => 'khatna',
            'num'      => '০৪',
            'icon'     => 'fa-solid fa-shield-halved',
            'icon_cls' => 'bg-emerald-50 text-clinicGreen',
            'title_bn' => 'ব্যথামুক্ত ডিভাইস কসমেটিক খতনা (মুসলমানি)',
            'title_en' => 'Bloodless Device Cosmetic Circumcision',
            'desc_bn'  => 'শিশু ও বড়দের জন্য সম্পূর্ণ স্বাস্থ্যসম্মত, রক্তপাতবিহীন ও ব্যথামুক্ত আধুনিক ডিভাইস কসমেটিকস সুন্নতে খতনা।',
            'desc_en'  => 'Safe, hygienic, bloodless, and painless modern device cosmetic circumcision with rapid recovery.',
            'tags_bn'  => ['রক্তপাতবিহীন', 'ডিভাইস কসমেটিক', 'দ্রুত সুস্থতা'],
            'tags_en'  => ['Bloodless', 'Modern Device', 'Fast Recovery'],
        ],
        [
            'id'       => 'gynecology',
            'num'      => '০৫',
            'icon'     => 'fa-solid fa-person-pregnant',
            'icon_cls' => 'bg-blue-50 text-navy',
            'title_bn' => 'গাইনি ও গর্ভধারণকালীন সেবা',
            'title_en' => 'Gynecology & Maternity Care',
            'desc_bn'  => 'গর্ভবতী মায়েদের নিয়মিত চেকআপ এবং নারীদের গাইনি সংক্রান্ত সকল সমস্যার পরামর্শ ও চিকিৎসা।',
            'desc_en'  => 'Regular antenatal checkups and confidential consultation for women’s gynecological health.',
            'tags_bn'  => ['গর্ভকালীন চেকআপ', 'স্ত্রী রোগ চিকিৎসা'],
            'tags_en'  => ['Antenatal Care', 'Women’s Health'],
        ],
        [
            'id'       => 'general',
            'num'      => '০৬',
            'icon'     => 'fa-solid fa-stethoscope',
            'icon_cls' => 'bg-emerald-50 text-clinicGreen',
            'title_bn' => 'শিশু, মেডিসিন, ডায়াবেটিস ও চর্ম-যৌন',
            'title_en' => 'Pediatrics, Medicine, Diabetes & Skin',
            'desc_bn'  => 'শিশুদের জ্বর-ঠান্ডা-কাশি-হাঁপানি, বড়দের মেডিসিন, ডায়াবেটিস নিয়ন্ত্রণ এবং চর্ম ও যৌন রোগের নির্ভরযোগ্য চিকিৎসা।',
            'desc_en'  => 'Everyday care for child fever/cough/asthma, general medicine, diabetes management, skin and sexual health.',
            'tags_bn'  => ['ডায়াবেটিস', 'চর্ম ও যৌন', 'শিশু ও মেডিসিন'],
            'tags_en'  => ['Diabetes', 'Skin & Sexual', 'Child & Medicine'],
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
            'a_bn' => 'হ্যাঁ, আমাদের ক্লিনিকে নিজস্ব ডিজিটাল OPG এক্স-রে মেশিন রয়েছে, তাই মাত্র কয়েক মিনিটেই রিপোর্ট পাওয়া যায়।',
            'a_en' => 'Yes, our in-clinic digital OPG X-ray unit delivers crisp diagnostic reports within minutes.',
        ],
        [
            'q_bn' => 'ডিভাইস কসমেটিক খতনার পর কি ভর্তি থাকতে হয়?',
            'q_en' => 'Does device cosmetic circumcision require hospital admission?',
            'a_bn' => 'না, এটি রক্তপাতবিহীন ও ব্যথামুক্ত ১৫–২০ মিনিটের প্রক্রিয়া। কাজ শেষেই রোগী স্বাভাবিকভাবে বাসায় ফিরতে পারেন।',
            'a_en' => 'No admission is needed. It is a bloodless, painless 15–20 minute procedure and the patient goes home right away.',
        ],
        [
            'q_bn' => 'বাঁকা বা ফাঁকা দাঁত সোজা করতে কতদিন সময় লাগে?',
            'q_en' => 'How long does braces treatment take?',
            'a_bn' => 'দাঁতের অবস্থার ওপর নির্ভর করে সাধারণত ৬ থেকে ১৮ মাসের মধ্যে দাঁত সুন্দরভাবে সোজা হয়ে আসে।',
            'a_en' => 'Depending on alignment complexity, orthodontic treatment typically takes 6 to 18 months.',
        ],
    ];
}
