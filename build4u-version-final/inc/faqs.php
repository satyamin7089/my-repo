<?php
/**
 * FAQ content for the Build4U FAQ page.
 *
 * Every question is taken from build4u.in. The general group is build4u.in's own
 * "Frequently asked questions" block; each solution group mirrors that solution's
 * FAQ on its own page.
 *
 * The data lives here so the FAQ page template, the home page cards and any
 * future template can all read the same source.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

/**
 * All FAQ groups, keyed by solution slug.
 *
 * @return array
 */
function build4u_faq_groups() {
	return array(
		'general' => array(
			'label' => 'General',
			'items' => array(
				array(
					'What digital services do you provide?',
					'Five solutions that work on their own or together: Website4U (website development), WhatsApp4U (WhatsApp Business API), SEO4U (search engine optimisation), SMO4U (social media optimisation) and Marketing4U (email marketing).',
				),
				array(
					'Can I choose only one service?',
					'Yes. Start with one solution or combine them. Each is built to work with the others.',
				),
				array(
					'Can you manage my website and digital marketing together?',
					'Yes. Website, WhatsApp, search, social and email are planned together so your channels support each other instead of competing.',
				),
				array(
					'How do I know which service my business needs?',
					'We start from the outcome you want — more leads, better communication, a stronger presence, B2B sales or retention — then combine the solutions that move it. The free digital presence assessment is the fastest way to find out.',
				),
				array(
					'Do you work with small businesses?',
					'Yes. We help Indian SMEs, MSMEs, startups, manufacturers, traders, exporters, professional firms, and local and e-commerce businesses.',
				),
				array(
					'What information do you need before starting?',
					'Your business, your audience, your current website and the enquiries you want more of. That is enough for us to review your needs and recommend a first step.',
				),
				array(
					'How do project timelines work?',
					'We agree milestones before starting, so you know what happens in each stage rather than waiting for a surprise. Timelines depend on scope — a landing page moves faster than a full e-commerce build.',
				),
				array(
					'Do you provide ongoing support?',
					'Yes. Ongoing support after launch is part of how we work, and recurring services such as SEO, social, email campaigns, maintenance and support can be quoted alongside the build.',
				),
				array(
					'Can existing websites be redesigned or optimised?',
					'Yes. Website redesign is part of Website4U, and SEO4U can audit and improve an existing site without a full rebuild.',
				),
				array(
					'How can I request a proposal?',
					'Request a consultation, or message us on WhatsApp. We review your requirement, contact you the way you prefer, and you receive a clear recommendation and quote.',
				),
			),
		),
		'website4u' => array(
			'label' => 'Website4U',
			'icon'  => 'i-web',
			'items' => array(
				array(
					'How long does a business website take?',
					'It depends on scope. A landing page moves faster than a full e-commerce build. We agree the milestones before starting, so you know what happens in each week rather than waiting for a surprise.',
				),
				array(
					'Will my website work on mobile phones?',
					'Yes. Every build is mobile-first: layouts are designed for small screens first and then expanded, so the site works properly on the phones your customers actually use.',
				),
				array(
					'Can you redesign my existing website?',
					'Yes. We can redesign an existing site, keeping the content and search equity that already works while improving structure, speed and the path to an enquiry.',
				),
				array(
					'Is the website ready for SEO?',
					'Yes. Websites are built with SEO-ready architecture — clean headings, semantic structure and fast pages — so SEO4U has a sound foundation to work from.',
				),
				array(
					'Do you arrange domain and hosting?',
					'We guide you through domain and hosting so the accounts stay in your name. You own the domain, the hosting and the website code.',
				),
				array(
					'Do you offer maintenance?',
					'Yes. Website maintenance is part of the Website4U scope — updates, backups, small content changes and performance checks after launch, so the site keeps working as your business changes.',
				),
				array(
					'Who writes the website content?',
					'Content writing is an optional add-on. If you provide the material, we structure and edit it around your services and the enquiries you want.',
				),
				array(
					'Can you build an online store?',
					'Yes. E-commerce websites are part of the Website4U scope: product pages, cart and checkout, payment integration and mobile-first layouts, with WhatsApp available for order updates.',
				),
				array(
					'Will enquiries reach me directly?',
					'Yes. Every build includes lead-generation forms and WhatsApp integration, so an enquiry goes straight to your inbox and to WhatsApp instead of sitting in a dashboard.',
				),
				array(
					'Can I see how my website performs?',
					'Yes. Analytics integration is included, so you can see visits, enquiries and where they came from — and we report on enquiries, not just traffic.',
				),
			),
		),
		'whatsapp4u' => array(
			'label' => 'WhatsApp4U',
			'icon'  => 'i-whatsapp',
			'items' => array(
				array(
					'What is the WhatsApp Business Platform?',
					'It is the official business API from Meta. It lets a business send and receive messages at scale with approved templates, team access and integration options — unlike the free consumer app.',
				),
				array(
					'Will my customers need to install anything?',
					'No. Customers message you on the WhatsApp they already use. Only your team works inside the business platform.',
				),
				array(
					'Can my existing phone number be used?',
					'In many cases yes, subject to Meta\'s eligibility rules for that number. We check this during setup and explain the options before anything is migrated.',
				),
				array(
					'How do you avoid number bans?',
					'We use official platform access, approved templates and consent-based messaging only. We do not use browser automation or scraped contact lists.',
				),
				array(
					'Can several people in my team reply?',
					'Yes. Multi-user workflows give your team shared access with clear ownership, so conversations are answered rather than left unread.',
				),
				array(
					'Does WhatsApp connect to my other channels?',
					'It can. Website forms, email and social enquiries can be routed alongside WhatsApp so follow-up happens in one place.',
				),
			),
		),
		'seo4u' => array(
			'label' => 'SEO4U',
			'icon'  => 'i-seo',
			'items' => array(
				array(
					'How long does SEO take?',
					'SEO is research-based work and it takes time. We spend the first weeks analysing your website, competitors and the queries your buyers type, then produce the pages and blogs. Movement usually appears from six to twelve weeks and compounds after that.',
				),
				array(
					'Do you guarantee first-page rankings?',
					'No. Nobody controls search results. We commit to the research, the content and transparent reporting, and we explain every change we make.',
				),
				array(
					'What is the difference between on-page and technical SEO?',
					'On-page SEO improves content and page elements. Technical SEO focuses on crawling, indexing, architecture and performance. Both matter, and we work on them together.',
				),
				array(
					'Can you help with local search?',
					'Yes. We work on Google Business Profile and local page structure so nearby buyers find your business rather than a generic directory listing.',
				),
				array(
					'How is SEO performance measured?',
					'Through Google Search Console clicks, impressions, keyword visibility and — most importantly — the enquiries those visits produce.',
				),
				array(
					'Can SEO4U work with my existing website?',
					'Yes. We can audit and improve an existing site, or build the SEO-ready structure as part of a Website4U rebuild.',
				),
			),
		),
		'smo4u' => array(
			'label' => 'SMO4U',
			'icon'  => 'i-social',
			'items' => array(
				array(
					'Which social media platforms should my business use?',
					'The most suitable platforms depend on your target audience, industry and business goals. We recommend the two or three where your buyers actually spend time, rather than spreading effort everywhere.',
				),
				array(
					'Do you plan the content, or just post it?',
					'We plan it. A monthly calendar of post themes, captions and publishing schedule is agreed with you before anything goes live.',
				),
				array(
					'Can you reply to comments and messages automatically?',
					'Yes, for common questions — and real buyer conversations are handed to a person. Automation handles the first response, not the relationship.',
				),
				array(
					'Is this paid advertising?',
					'No. SMO4U is organic social media optimisation. Paid ads management is a separate optional add-on.',
				),
				array(
					'Do we keep ownership of our accounts and creatives?',
					'Yes. Your handles, audience and creative assets stay yours, and you receive editable source templates after handover.',
				),
				array(
					'How is performance measured?',
					'Through reach, engagement, profile visits and the enquiries those visits produce — not follower counts alone.',
				),
			),
		),
		'marketing4u' => array(
			'label' => 'Marketing4U',
			'icon'  => 'i-email',
			'items' => array(
				array(
					'Do you use purchased email lists?',
					'Never. We only email contacts who have opted in. Purchased lists damage your sending reputation and breach consent rules.',
				),
				array(
					'How do you keep emails out of spam?',
					'By authenticating your sending domain correctly, keeping lists clean, pruning bounces and sending only to people who expect to hear from you.',
				),
				array(
					'What kind of automated sequences work for Indian SMEs?',
					'Welcome and capability overviews for new enquiries, proof and case-led follow-ups for open quotes, and reminder sequences for renewals and repeat orders.',
				),
				array(
					'Can email follow-up connect to my other channels?',
					'Yes. Email can sit alongside WhatsApp and website enquiries so follow-up happens in one place instead of three.',
				),
				array(
					'Do we own our subscriber data and templates?',
					'Yes. Your lists, domain reputation and templates stay yours, and you receive the modular email system after handover.',
				),
				array(
					'How is email performance measured?',
					'Through delivery, replies, clicks, bookings and repeat orders — opens alone are not treated as success.',
				),
			),
		),
	);
}

/**
 * The FAQ group for a slug, falling back to general.
 *
 * @param string $slug Group slug.
 * @return array
 */
function build4u_faq_group( $slug ) {
	$groups = build4u_faq_groups();

	return isset( $groups[ $slug ] ) ? $groups[ $slug ] : $groups['general'];
}

/**
 * FAQPage JSON-LD for the FAQ page, built from the same groups the page renders.
 */
function build4u_faq_schema() {
	if ( 'faq' !== build4u_current_page() ) {
		return;
	}

	$entities = array();
	foreach ( build4u_faq_groups() as $group ) {
		foreach ( $group['items'] as $item ) {
			$entities[] = array(
				'@type'          => 'Question',
				'name'           => wp_strip_all_tags( $item[0] ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => wp_strip_all_tags( $item[1] ),
				),
			);
		}
	}

	$graph = array(
		array(
			'@type'      => 'FAQPage',
			'@id'        => home_url( '/faq/' ) . '#faq',
			'url'        => home_url( '/faq/' ),
			'name'       => 'Frequently asked questions',
			'isPartOf'   => array( '@id' => home_url( '/' ) . '#website' ),
			'about'      => array( '@id' => home_url( '/' ) . '#organization' ),
			'inLanguage' => 'en-IN',
			'mainEntity' => $entities,
		),
		array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ),
				array( '@type' => 'ListItem', 'position' => 2, 'name' => 'FAQ', 'item' => home_url( '/faq/' ) ),
			),
		),
	);

	printf( "<script type=\"application/ld+json\">%s</script>\n", wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'build4u_faq_schema' );
