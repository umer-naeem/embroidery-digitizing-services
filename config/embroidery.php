<?php

return [
    'admin_email' => env('ADMIN_NOTIFICATION_EMAIL', 'admin@example.com'),

    'services' => [
        'logo-digitizing' => [
            'name' => 'Logo Digitizing',
            'price' => 15,
            'summary' => 'Sharp, clean embroidery files for corporate logos, uniforms, and branded merchandise.',
            'description' => 'Our logo digitizing service converts your artwork into production-ready embroidery files with clean stitch paths, balanced densities, and smooth run sequencing for consistent machine output.',
            'features' => [
                'Production-ready DST, EMB, PES, and common machine formats',
                'Manual stitch path optimization for clean sew-outs',
                'Ideal for polos, uniforms, promotional apparel, and bags',
                'Unlimited revisions for workable design adjustments',
            ],
            'samples' => ['Corporate crest', 'Minimal monogram', 'Text logo'],
        ],
        '3d-puff-digitizing' => [
            'name' => '3D Puff Digitizing',
            'price' => 20,
            'summary' => 'High-impact raised embroidery built for caps and statement branding.',
            'description' => 'We create 3D puff files with controlled underlay, satin coverage, and foam-friendly sequencing so your lettering and shapes stand tall without losing edge definition.',
            'features' => [
                'Optimized for foam coverage and raised embroidery',
                'Best suited for bold letters and cap fronts',
                'Balanced pull compensation for crisp edges',
                'Tested structure for smooth machine runs',
            ],
            'samples' => ['Bold cap lettering', 'Raised initials', 'Streetwear emblem'],
        ],
        'cap-digitizing' => [
            'name' => 'Cap Digitizing',
            'price' => 18,
            'summary' => 'Cap-focused digitizing with center-out sequencing for stable stitching.',
            'description' => 'Cap embroidery requires special planning for structure, direction, and registration. We digitize specifically for cap frames to keep designs stable and balanced during production.',
            'features' => [
                'Center-out digitizing strategy for cap frames',
                'Support for structured and unstructured caps',
                'Reduced distortion on curved surfaces',
                'Clean lettering and border control',
            ],
            'samples' => ['Front cap logo', 'Curved text cap', 'Sports team badge'],
        ],
        'left-chest-digitizing' => [
            'name' => 'Left Chest Digitizing',
            'price' => 12,
            'summary' => 'Compact, readable embroidery files for polos, uniforms, and shirts.',
            'description' => 'Left chest designs need clean detail at small sizes. We simplify and optimize elements to keep text readable and logos professional on garments with limited embroidery space.',
            'features' => [
                'Small-format optimization for readability',
                'Ideal for polos, scrubs, dress shirts, and uniforms',
                'Balanced density for lightweight garments',
                'Fast turnaround for recurring corporate orders',
            ],
            'samples' => ['Uniform crest', 'Clinic logo', 'Business monogram'],
        ],
        'jacket-back-digitizing' => [
            'name' => 'Jacket Back Digitizing',
            'price' => 30,
            'summary' => 'Large-format embroidery files for statement jacket and outerwear branding.',
            'description' => 'We prepare large jacket back artwork with efficient sequencing, compensation, and stitch planning to maintain coverage quality on heavier garments and larger stitch areas.',
            'features' => [
                'Large design planning for broad stitch fields',
                'Suitable for jackets, hoodies, and outerwear',
                'Structured sequencing for smoother production runs',
                'Optimized coverage without excessive density',
            ],
            'samples' => ['Back patch style logo', 'Club emblem', 'Large mascot design'],
        ],
        'vector-conversion' => [
            'name' => 'Vector Conversion',
            'price' => 10,
            'summary' => 'Scalable vector artwork for printing, branding, and embroidery preparation.',
            'description' => 'We convert raster artwork into clean vector files for print, signage, branding, and future embroidery digitizing. Each file is redrawn for clarity and scalability.',
            'features' => [
                'Editable AI, EPS, PDF, and SVG outputs',
                'Clean path redraws from blurry or low-res images',
                'Useful for print shops, branding kits, and embroidery prep',
                'Fast revisions for color or shape adjustments',
            ],
            'samples' => ['Raster logo redraw', 'Badge cleanup', 'Vector mascot'],
        ],
        'patch-digitizing' => [
            'name' => 'Patch Digitizing',
            'price' => 18,
            'summary' => 'Patch-ready files with strong borders, fills, and clean edge control.',
            'description' => 'Patch embroidery needs stable borders and balanced fills. We digitize embroidered patch artwork for merrow, laser-cut, and heat-seal workflows with attention to edge quality and detail.',
            'features' => [
                'Designed for embroidered and twill patch workflows',
                'Clean borders and detail hierarchy for small formats',
                'Suitable for clubs, uniforms, and tactical patches',
                'Works with merrow and heat-seal finishing processes',
            ],
            'samples' => ['Shield patch', 'Tactical badge', 'Club emblem'],
        ],
    ],

    'testimonials' => [
        [
            'name' => 'Michael R.',
            'role' => 'Apparel Brand Owner',
            'quote' => 'The stitch quality was clean, the turnaround was fast, and revisions were handled without any hassle.',
        ],
        [
            'name' => 'Sarah K.',
            'role' => 'Promotional Products Manager',
            'quote' => 'They understood production needs immediately and delivered files that ran smoothly on our machines.',
        ],
        [
            'name' => 'Daniel P.',
            'role' => 'Embroidery Shop Manager',
            'quote' => 'Great communication, strong digitizing quality, and reliable support whenever we needed updates.',
        ],
    ],

    'faqs' => [
        [
            'question' => 'What file formats do you deliver?',
            'answer' => 'We deliver common embroidery machine formats including DST, PES, EMB, JEF, EXP, VP3, and other formats on request.',
        ],
        [
            'question' => 'How quickly can I receive my file?',
            'answer' => 'Standard turnaround is usually 4 to 12 hours depending on design complexity. Rush orders can be prioritized.',
        ],
        [
            'question' => 'Do you offer revisions?',
            'answer' => 'Yes. We include unlimited workable revisions to help you achieve the right sew-out result.',
        ],
        [
            'question' => 'Can I upload low-resolution artwork?',
            'answer' => 'Yes. We can review low-resolution files and either digitize them directly or recommend vector conversion first when needed.',
        ],
    ],
];
