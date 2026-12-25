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
					'A focused business website typically takes a few weeks; larger or e-commerce sites take longer. We agree a timeline after discovery, based on pages, features and how quickly content is ready.',
				),
				array(
					'Will my website work on mobile phones?',
					'Yes. Every site is designed mobile-first and tested on common phone, tablet and desktop sizes.',
				),
				array(
					'Can you redesign my existing website?',
					'Yes. We review what works today, keep valuable content and search signals where possible, and rebuild the experience around your current goals.',
				),
				array(
					'Is the website ready for SEO?',
					'We build with clean structure, page titles, meta descriptions, fast loading and readable URLs. Ongoing ranking work is part of SEO4U.',
				),
				array(
					'Do you arrange domain and hosting?',
					'We can advise on and set up domain and hosting in your name, or work with what you already have. Third-party charges are billed by the provider.',
				),
				array(
					'Do you offer maintenance?',
					'Yes. Maintenance plans cover updates, backups, security checks and small content changes.',
				),
				array(
					'Who writes the website content?',
					'You know your business best, so we start from your input. We can structure, edit and write copy as an optional service.',
				),
				array(
					'Can you build an online store?',
					'Yes. We build e-commerce websites with product catalogues, payments and order flows suited to your scale.',
				),
				array(
					'Will enquiries reach me directly?',
					'Lead forms can send enquiries to email, WhatsApp or a CRM, depending on how your team works.',
				),
				array(
					'Can I see how my website performs?',
					'We set up analytics so you can see visits, sources and enquiries, with consent handling where required.',
				),
			
			),
		),
		'whatsapp4u' => array(
			'label' => 'WhatsApp4U',
			'icon'  => 'i-whatsapp',
			'items' => array(
				array(
					'What is the WhatsApp Business Platform (API)?',
					'It is Meta’s platform for medium and larger businesses to send and receive WhatsApp messages at scale through software, with templates, automation and integrations.',
				),
				array(
					'How is it different from the WhatsApp Business App?',
					'The app runs on one phone for small teams. The Platform connects to software, supports multiple users, automation, CRM integration and approved bulk notifications.',
				),
				array(
					'Is business verification required?',
					'Verification through Meta Business Manager is usually needed for higher messaging limits and some features. We guide you through the current requirements.',
				),
				array(
					'Can I use my existing phone number?',
					'Often yes, but a number registered on the Platform generally cannot be used in the regular WhatsApp app at the same time. We review options before setup.',
				),
				array(
					'What are message templates?',
					'Pre-approved message formats used to start conversations, such as order updates or reminders. Meta reviews templates before use.',
				),
				array(
					'What can be automated?',
					'Greetings, FAQs, lead qualification questions, routing to the right team member and notification flows.',
				),
				array(
					'Do customers need to opt in?',
					'Yes. You need customer consent before sending business-initiated messages, in line with WhatsApp’s policies.',
				),
				array(
					'Can it connect to my CRM?',
					'Yes. Conversations and leads can be linked to common CRMs or to your own systems through integrations.',
				),
				array(
					'Can visitors start a chat from my website?',
					'Yes. We add website chat buttons and entry points that open a pre-filled WhatsApp conversation.',
				),
				array(
					'What does messaging cost?',
					'Meta charges per conversation or message type, and rates change over time. We share the current official pricing during consultation rather than quoting fixed figures here.',
				),
			
			),
		),
		'seo4u' => array(
			'label' => 'SEO4U',
			'icon'  => 'i-seo',
			'items' => array(
				array(
					'How does SEO work?',
					'We improve your site’s technical health, content and authority so search engines can understand it and match it to relevant searches.',
				),
				array(
					'How long before I see results?',
					'SEO is a long-term channel. Early improvements can appear within weeks; meaningful growth usually builds over several months.',
				),
				array(
					'Can you guarantee rankings?',
					'No. No one can guarantee search rankings or results, because search engines control their own algorithms. We commit to a clear process, transparent reporting and steady improvement.',
				),
				array(
					'What is local SEO?',
					'Optimising your Google Business Profile, local pages and listings so you appear for searches in the areas you serve.',
				),
				array(
					'What is technical SEO?',
					'Fixing issues such as page speed, crawlability, indexing, structured data and mobile usability.',
				),
				array(
					'Do I need to create new content?',
					'Usually yes. Helpful, focused content is one of the strongest signals. We can plan, write or optimise it with you.',
				),
				array(
					'How do you choose keywords?',
					'We research what your customers actually search for, then prioritise terms by relevance and intent, not just volume.',
				),
				array(
					'What reports will I get?',
					'Regular reports on visibility, traffic, enquiries and the work completed, in plain language.',
				),
				array(
					'Can you optimise my existing website?',
					'Yes. Most engagements start with an audit of your current site.',
				),
			
			),
		),
		'smo4u' => array(
			'label' => 'SMO4U',
			'icon'  => 'i-social',
			'items' => array(
				array(
					'Which platforms should my business use?',
					'It depends on your audience. B2B firms often prioritise LinkedIn; retail and consumer brands may lean on Instagram, Facebook or YouTube. We recommend after a review.',
				),
				array(
					'Do you create the content?',
					'Yes. We plan, design and write posts, and can work with your photos, videos and brand assets.',
				),
				array(
					'How often will you post?',
					'Posting frequency is agreed in your plan, based on goals, channels and the content you can support.',
				),
				array(
					'Do I approve posts before publishing?',
					'Yes. We share a content calendar for review and only publish approved posts.',
				),
				array(
					'Do you handle comments and messages?',
					'Engagement support can be included. Sensitive or sales-specific queries are routed to your team.',
				),
				array(
					'Is paid promotion included?',
					'Organic optimisation is the core. Paid campaigns are optional, and ad spend is billed by the platform separately.',
				),
				array(
					'Will you follow our brand guidelines?',
					'Yes. If you don’t have guidelines yet, we help define simple ones for colours, tone and visuals.',
				),
				array(
					'What reporting do you provide?',
					'Regular reports on reach, engagement, follower growth and traffic to your website.',
				),
			
			),
		),
		'marketing4u' => array(
			'label' => 'Marketing4U',
			'icon'  => 'i-email',
			'items' => array(
				array(
					'What do you set up for a campaign?',
					'Goals, audience segments, templates, content, sending schedule and tracking, ready for your approval.',
				),
				array(
					'Can I use my existing email list?',
					'Yes, if contacts have agreed to receive emails from you. We help clean and organise the list before sending.',
				),
				array(
					'How do you handle consent?',
					'We only email people who have opted in, include clear unsubscribe options and follow applicable privacy rules.',
				),
				array(
					'What is segmentation?',
					'Grouping contacts by interest, stage or behaviour so each group receives more relevant messages.',
				),
				array(
					'What can be automated?',
					'Welcome series, enquiry follow-ups, nurture sequences, re-engagement and post-purchase emails.',
				),
				array(
					'Do you design email templates?',
					'Yes. Templates are on-brand, mobile-friendly and reusable.',
				),
				array(
					'How do you protect deliverability?',
					'Domain authentication, list hygiene, sensible sending volumes and content checks help emails reach the inbox.',
				),
				array(
					'What will I be able to measure?',
					'Opens, clicks, conversions, unsubscribes and the leads or sales influenced by each campaign.',
				),
				array(
					'Can it connect to my website forms?',
					'Yes. New enquiries can enter the right nurture sequence automatically.',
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
