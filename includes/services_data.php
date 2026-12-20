<?php
declare(strict_types=1);

function get_default_services(): array
{
    return [
        [
            'id'         => 'dental',
            'num'        => '০১',
            'icon'       => 'fa-solid fa-tooth',
            'icon_cls'   => 'bg-blue-50 text-navy',
            'title_bn'   => 'ডেন্টাল কেয়ার ও বাঁকা দাঁতের ব্রেসেস',
            'title_en'   => 'Dental Care & Orthodontics (Braces)',
            'desc_bn'    => 'দাঁত ব্যথা, ফিলিং, রুট ক্যানেল, স্কেলিং এবং বাঁকা বা ফাঁকা দাঁত ব্রেসেস দিয়ে সোজা করার নিয়মিত চিকিৎসা।',
            'desc_en'    => 'Toothache relief, fillings, root canal, scaling, and orthodontic braces/clips.',
            'details_bn' => 'রুট ক্যানেল ট্রিটমেন্ট (RCT), লাইট-কিউর ফিলিং, দাঁত বাঁধাই ও ক্যাপ লাগানো, আলট্রাসনিক স্কেলিং ও পলিশিং, এবং অরথোডন্টিক ব্রেসেস/ক্লিপ দ্বারা উঁচু-নিচু বা ফাঁকা দাঁত স্থায়ীভাবে সোজা করা হয়।',
            'details_en' => 'Single/multi-visit Root Canal Treatment, tooth-colored light-cure fillings, crowns & bridges, ultrasonic scaling, and fixed orthodontic braces alignment.',
            'tags_bn'    => ['বাঁকা দাঁত সোজা করা', 'রুট ক্যানেল ও ফিলিং', 'স্কেলিং ও ক্যাপ'],
            'tags_en'    => ['Braces Alignment', 'Root Canal & Filling', 'Scaling & Crowns'],
        ],
        [
            'id'         => 'opg',
            'num'        => '০২',
            'icon'       => 'fa-solid fa-x-ray',
            'icon_cls'   => 'bg-blue-50 text-navy',
            'title_bn'   => 'দাঁতের ডিজিটাল OPG এক্স-রে',
            'title_en'   => 'Digital Dental & OPG X-Ray',
            'desc_bn'    => 'চিকিৎসা শুরুর আগে দাঁত ও চোয়ালের নিখুঁত অবস্থা দেখার জন্য ক্লিনিকেই ডিজিটাল OPG এক্স-রে করা হয়।',
            'desc_en'    => 'In-clinic modern digital panoramic OPG X-ray for fast, accurate jaw diagnosis.',
            'details_bn' => 'আক্কেল দাঁত, চোয়ালের হাড়, রুট ক্যানেল ও ব্রেসেস চিকিৎসার পরিকল্পনা করতে সম্পূর্ণ চোয়ালের পরিষ্কার ডিজিটাল OPG এক্স-রে মাত্র কয়েক মিনিটেই সরবরাহ করা হয়।',
            'details_en' => 'High-resolution full-jaw panoramic OPG imaging delivered in minutes for impacted wisdom teeth, bone assessment, and orthodontic planning.',
            'tags_bn'    => ['পূর্ণ চোয়াল OPG', 'তাৎক্ষণিক রিপোর্ট'],
            'tags_en'    => ['Full-Jaw OPG', 'Instant Report'],
        ],
        [
            'id'         => 'oral',
            'num'        => '০৩',
            'icon'       => 'fa-solid fa-kit-medical',
            'icon_cls'   => 'bg-red-50 text-brickAlert',
            'title_bn'   => 'জিহ্বা, মাড়ি ও মুখের ঘা/ক্যান্সার চিকিৎসা',
            'title_en'   => 'Oral Ulcer, Gum & Cancer Surgery',
            'desc_bn'    => 'জিহ্বা, মাড়ি বা গালের ভেতরের অংশে দীর্ঘদিনের ঘা, টিউমার বা মুখের ক্যান্সারের পরীক্ষা ও চিকিৎসা।',
            'desc_en'    => 'Evaluation, minor surgery, and care for chronic tongue, gum, or cheek ulcers and oral cancer.',
            'details_bn' => 'মাড়ি ফুলে যাওয়া, রক্ত পড়া, আক্কেল দাঁত অপসারণ, মুখের ভেতরে দীর্ঘদিন ধরে না সেরে ওঠা ঘা, ফোলা বা টিউমার বায়োপসি ও প্রারম্ভিক পর্যায়ের চিকিৎসা করা হয়।',
            'details_en' => 'Gum disease management, surgical wisdom tooth extraction, biopsy/evaluation of non-healing oral ulcers, cysts, and early oral surgery.',
            'tags_bn'    => ['মুখের ঘা ও মাড়ি', 'অপারেশন ও চিকিৎসা'],
            'tags_en'    => ['Oral Ulcer', 'Oral Surgery'],
        ],
        [
            'id'         => 'khatna',
            'num'        => '০৪',
            'icon'       => 'fa-solid fa-shield-halved',
            'icon_cls'   => 'bg-emerald-50 text-clinicGreen',
            'title_bn'   => 'ব্যথামুক্ত ডিভাইস কসমেটিক খতনা (মুসলমানি)',
            'title_en'   => 'Bloodless Device Cosmetic Circumcision',
            'desc_bn'    => 'শিশু ও বড়দের জন্য সম্পূর্ণ স্বাস্থ্যসম্মত, রক্তপাতবিহীন ও ব্যথামুক্ত আধুনিক ডিভাইস কসমেটিক খতনা।',
            'desc_en'    => 'Hygienic, bloodless, painless modern device cosmetic circumcision.',
            'details_bn' => 'সেলাই ও অতিরিক্ত রক্তপাত ছাড়াই মাত্র ১৫–২০ মিনিটে আধুনিক ওয়ান-টাইম জীবাণুমুক্ত ডিভাইসে খতনা সম্পন্ন করা হয়; ভর্তি থাকতে হয় না এবং শিশু দ্রুত স্বাভাবিকভাবে চলাফেরা করতে পারে।',
            'details_en' => 'Sutureless, bloodless 15–20 minute procedure using sterile single-use medical devices with rapid recovery and zero overnight stay.',
            'tags_bn'    => ['রক্তপাতবিহীন', 'ডিভাইস কসমেটিক', 'ভর্তি ছাড়াই সেবা'],
            'tags_en'    => ['Bloodless', 'Modern Device', 'Day-Care'],
        ],
        [
            'id'         => 'gynecology',
            'num'        => '০৫',
            'icon'       => 'fa-solid fa-person-pregnant',
            'icon_cls'   => 'bg-blue-50 text-navy',
            'title_bn'   => 'গাইনি ও গর্ভধারণকালীন সেবা',
            'title_en'   => 'Gynecology & Maternity Care',
            'desc_bn'    => 'গর্ভবতী মায়েদের নিয়মিত চেকআপ এবং নারীদের গাইনি সংক্রান্ত সকল সমস্যার পরামর্শ ও চিকিৎসা।',
            'desc_en'    => 'Antenatal checkups and confidential consultation for women’s gynecological health.',
            'details_bn' => 'গর্ভাবস্থার নিয়মিত পরীক্ষা-নিরীক্ষা ও পুষ্টি পরামর্শ, অনিয়মিত মাসিক, তলপেটে ব্যথা, সাদাস্রাব এবং প্রসব-পরবর্তী মায়েদের স্বাস্থ্য পরামর্শ সম্পূর্ণ গোপনীয়তার সাথে প্রদান করা হয়।',
            'details_en' => 'Antenatal maternal follow-ups, menstrual irregularity evaluation, pelvic care, and post-natal checkups in a private setting.',
            'tags_bn'    => ['গর্ভকালীন চেকআপ', 'স্ত্রী রোগ চিকিৎসা'],
            'tags_en'    => ['Antenatal Care', 'Women’s Health'],
        ],
        [
            'id'         => 'general',
            'num'        => '০৬',
            'icon'       => 'fa-solid fa-stethoscope',
            'icon_cls'   => 'bg-emerald-50 text-clinicGreen',
            'title_bn'   => 'শিশু, মেডিসিন, ডায়াবেটিস ও চর্ম-যৌন',
            'title_en'   => 'Pediatrics, Medicine, Diabetes & Skin',
            'desc_bn'    => 'শিশুদের জ্বর-ঠান্ডা-কাশি-হাঁপানি, বড়দের মেডিসিন, ডায়াবেটিস এবং চর্ম ও যৌন রোগের চিকিৎসা।',
            'desc_en'    => 'Care for child fever/cough, adult medicine, diabetes control, and skin/sexual health.',
            'details_bn' => 'নবজাতক ও শিশুদের জ্বর-ঠান্ডা ও পুষ্টি পরামর্শ, উচ্চ রক্তচাপ ও ডায়াবেটিস নিয়ন্ত্রণ, গ্যাস্ট্রিক-আলসার, এলার্জি, একজিমা, দাদ-চুলকানি ও পুরুষ/যৌন স্বাস্থ্য পরামর্শ দেওয়া হয়।',
            'details_en' => 'Pediatric respiratory & growth care, diabetes and hypertension management, gastritis, eczema, fungal skin care, and confidential men’s health.',
            'tags_bn'    => ['ডায়াবেটিস', 'চর্ম ও যৌন', 'শিশু ও মেডিসিন'],
            'tags_en'    => ['Diabetes', 'Skin & Sexual', 'Child & Medicine'],
        ],
    ];
}

function get_clinic_services(): array
{
    if (function_exists('get_stored_services')) {
        return get_stored_services();
    }
    return get_default_services();
}

function get_default_sliders(): array
{
    return [
        [
            'id'          => 'slide_1',
            'badge_bn'    => 'পোস্তার ঢাল, পুরান ঢাকা',
            'badge_en'    => 'Postar Dhal, Old Dhaka',
            'title_bn'    => 'দাঁত ও মুখের আধুনিক চিকিৎসা এবং পরিবারের সবার স্বাস্থ্যসেবা',
            'title_en'    => 'Modern Dental Care & Trusted Family Healthcare Under One Roof',
            'subtitle_bn' => 'ডিজিটাল OPG এক্স-রে, বাঁকা দাঁতের ব্রেসেস, ব্যথামুক্ত ডিভাইস খতনা, গাইনি, শিশু ও মেডিসিন—সব এক ছাদের নিচে।',
            'subtitle_en' => 'In-clinic Digital OPG X-ray, orthodontic braces, bloodless device circumcision, gynecology, pediatrics & general medicine.',
            'image'       => 'assets/images/doctor-portrait.jpg',
            'cta_bn'      => 'অনলাইনে সিরিয়াল দিন',
            'cta_en'      => 'Book Serial Online',
            'cta_link'    => '#home-booking',
        ],
        [
            'id'          => 'slide_2',
            'badge_bn'    => 'ক্লিনিক ব্যানার ও ডায়াগনস্টিকস',
            'badge_en'    => 'Clinic Facilities & Digital OPG',
            'title_bn'    => 'লালবাগ শাহী মসজিদের দক্ষিণ পাশে আধুনিক OPG এক্স-রে ও ডিভাইস খতনা',
            'title_en'    => 'Digital OPG Dental X-Ray & Bloodless Device Circumcision',
            'subtitle_bn' => 'কালাচাঁন টাওয়ারের ২য় তলায় স্বাস্থ্যসম্মত ও পরিচ্ছন্ন পরিবেশে প্রতিদিন সকাল ১০টা – রাত ১০টা পর্যন্ত সেবা।',
            'subtitle_en' => 'Open daily 10 AM – 10 PM at 2nd Floor, Kalachan Tower with rapid digital imaging and family-friendly hygiene.',
            'image'       => 'assets/images/clinic-banner.jpg',
            'cta_bn'      => 'চিকিৎসার বিস্তারিত দেখুন',
            'cta_en'      => 'Explore Treatments',
            'cta_link'    => '#services',
        ],
        [
            'id'          => 'slide_3',
            'badge_bn'    => 'অর্থোডন্টিক্স ও হাসির যত্ন',
            'badge_en'    => 'Orthodontic Alignment Care',
            'title_bn'    => 'বাঁকা, উঁচু-নিচু ও ফাঁকা দাঁত সোজা করে সুন্দর স্বাভাবিক হাসি',
            'title_en'    => 'Confident Natural Smiles with Modern Braces Alignment',
            'subtitle_bn' => 'অভিজ্ঞ তত্ত্বাবধানে ক্লিপ/ব্রেসেস, রুট ক্যানেল, স্কেলিং ও ক্যাপের পরিপূর্ণ চিকিৎসা।',
            'subtitle_en' => 'Complete orthodontic alignment, root canal care, scaling, and tooth-colored restoration.',
            'image'       => 'assets/images/teeth-after.jpg',
            'cta_bn'      => 'আগে ও পরের ফলাফল দেখুন',
            'cta_en'      => 'See Before / After',
            'cta_link'    => '#results',
        ],
    ];
}

function get_clinic_sliders(): array
{
    if (function_exists('get_stored_sliders')) {
        return get_stored_sliders();
    }
    return get_default_sliders();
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
