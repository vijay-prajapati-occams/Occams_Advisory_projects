import { withBasePath } from "@/utils/basePath";

export const NAV_MENU = [
    { label: "About", path: "/about" },
    { label: "Clinical Services", path: "/clinical-services" },
    { label: "Research", path: "/research" },
    { label: "QME", path: "/qme" },
    {
        label: "Resources",
        children: [
            { label: "Blogs", path: "/blogs" },
            { label: "Press & Media", path: "/press-media" },
            { label: "Events", path: "/events" },
            { label: "Resources", path: "/resources" },
        ],
    },
];

export const SOCIAL_LINKS = [
    {
        name: "Facebook", href: "https://www.facebook.com/people/MindClaire/61560276094752/?mibextid=ZbWKwL",
        icon: withBasePath("/images/facebook.png"),
    },
    {
        name: "Twitter", href: "https://x.com/occamsadvisory",
        icon: withBasePath("/images/twitter.png"),
    },
    {
        name: "Instagram", href: "https://www.instagram.com/mindclaire/",
        icon: withBasePath("/images/instagram.png"),
    },
    {
        name: "YouTube", href: "https://www.youtube.com/@mindclaire",
        icon: withBasePath("/images/you-tube.png"),
    },
    {
        name: "LinkedIn", href: "https://www.linkedin.com/company/mindclaire/",
        icon: withBasePath("/images/linkedin.png"),
    },
];

export const CONDITIONS_TREATED = [
    {
        title: "Depression",
        description: "Persistent low mood, loss of motivation, and emotional flatness treated with an integrative, root-cause approach.",
        image: withBasePath("/images/depression.webp"),
    },
    {
        title: "Anxiety",
        description: "Generalized anxiety, social anxiety, panic, and worry, building tools that actually work in daily life.",
        image: withBasePath("/images/anxiety.webp"),
    },
    {
        title: "ADHD",
        description: "Attention, focus, and executive function challenges in children, teens, and adults, diagnosis and comprehensive management.",
        image: withBasePath("/images/adhd.webp"),
    },
    {
        title: "Integrative Modalities",
        description: "Beyond medication, incorporating nutrition, sleep, mindfulness, lifestyle medicine, and plant-based approaches alongside evidence-based psychiatry.",
        image: withBasePath("/images/integrative.webp"),
    },
    {
        title: "Autism Evaluation",
        description: "Comprehensive evaluation, practical guidance, and ongoing support for children and families.",
        image: withBasePath("/images/autism.webp"),
    },
];

export const METHODOLOGY_STEPS = [
    {
        title: "Free 15-Min Call",
        description: "Tell us what's going on. We'll let you know if MindClaire is the right fit.",
    },
    {
        title: "Comprehensive Evaluation",
        description: "A thorough first appointment your history, your goals, and a full picture of what's driving your symptoms.",
    },
    {
        title: "Personalized Plan",
        description: "A treatment plan that's tailored to you integrating evidence-based psychiatry with lifestyle and holistic approaches.",
    },
    {
        title: "Ongoing Partnership",
        description: "Regular follow-ups that adjust with you not a one-size-fits-all approach, but care that evolves as you do.",
    },
];

export const WORK_AREAS = [
    {
        icon: withBasePath("/icons/clinical-care.png"),
        title: "Clinical Care",
        description: "Integrative psychiatry across the lifespan autism, anxiety, sleep, and developmental conditions. Selective, high-touch, personalized care.",
    },
    {
        icon: withBasePath("/icons/clinical-research.png"),
        title: "Clinical Research",
        description: "Principal Investigator, Sub-Investigator, and DMC Chair for pediatric psychiatry programs advancing treatment science.",
    },
    {
        icon: withBasePath("/icons/qme.png"),
        title: "QME Evaluations",
        description: "Certified QME in California. Independent, objective, evidence-based psychiatric evaluations for workers' compensation cases.",
    },
    {
        icon: withBasePath("/icons/advisory.png"),
        title: "Advisory & Leadership",
        description: "Strategic guidance to health tech, nonprofits, and organizations at the intersection of mental health, behavioral science, and AI innovation.",
    },
    {
        icon: withBasePath("/icons/speaking.png"),
        title: "Speaking & Thought Leadership",
        description: "Insights on integrative care, AI in psychiatry, autism, and decision-making under uncertainty.",
    },
    {
        icon: withBasePath("/icons/forbes.png"),
        title: "Forbes Business Council",
        description: 'Member and contributor perspectives on mental health, AI, innovation, and leadership appear in Forbes and Women of Influence+.".',
    },
];

export const CLINICAL_SERVICES = [
    {
        icon: withBasePath("/icons/psychiatric-evaluation.png"),
        title: "Psychiatric Evaluation",
        description: "Every new patient begins with a comprehensive evaluation that looks at the full picture before any treatment decisions are made. The standard intake runs 90 minutes and covers current struggles, relationships, lifestyle, health history, and prior care. Minors and adults presenting with autism or a complex diagnostic picture are offered an extended 120-minute intake built for a fuller diagnostic and treatment-planning conversation.",
    },
    {
        icon: withBasePath("/icons/medication-management.png"),
        title: "Medication Management",
        description: "Where medication is part of the plan, Dr. Ritu prescribes deliberately, choosing and adjusting treatment to manage symptoms while minimizing side effects, and reviews it regularly as a patient's needs change.",
    },
    {
        icon: withBasePath("/icons/psychotherapy.png"),
        title: "Psychotherapy",
        description: "Dr. Ritu integrates several therapeutic approaches directly into care: Cognitive Behavioral Therapy to identify and shift destructive thought patterns, Interpersonal Therapy to strengthen relationships and social functioning, and Family Therapy to bring parents and family members into the treatment process where it helps.",
    }
];

export const FAQS = [
    {
        question: "What types of therapy do you offer?",
        answer: "Therapy is a core pillar of our comprehensive care. Depending on your or your child's needs, we utilize:",
        ul: [
            "Cognitive Behavioral Therapy (CBT): To reframe destructive or unhelpful thought patterns.",
            "Interpersonal Therapy (IPT): To improve social functioning and relationship dynamics.",
            "Family Supportive Therapy: To bring family members into the loop, resolving conflicts and improving communication at home",
        ],
    },
    {
        question: "What is “integrative psychiatry” and how does it differ from traditional psychiatry?",
        answer: "Integrative psychiatry combines evidence-based psychiatric care with attention to lifestyle, nutrition, sleep, stress, relationships, and other factors that influence mental health.",
    },
    {
        question: "What ages and conditions do you specialize in treating?",
        answer: "We work across the lifespan with children, adolescents, adults, and families, with care tailored to each individual’s needs.",
    },
    {
        question: "Will I be prescribed medication, or do you only use natural treatments?",
        answer: "Treatment is individualized. Medication may be recommended when appropriate, while lifestyle, behavioral, and therapeutic approaches are also considered.",
    },
];

export const SERVICE_LINKS = [
    {
        icon: withBasePath("/icons/clinical-care.png"),
        title: "Clinical and QME Services",
        subtitle: "Appointments, evaluation and patient inquiry",
    },
    {
        icon: withBasePath("/icons/speaking.png"),
        title: "Speaking and Advisory",
        subtitle: "Engagement, Boards and Advisory Roles",
    },
    {
        icon: withBasePath("/icons/clinical-research.png"),
        title: "Research Collaboration",
        subtitle: "Clinical, DMC, and Investigator Partnership",
    },
];

export const TAGS = [
    "DFAACAP Distinguished Fellow",
    "Double Board-Certified",
    "Former Faculty · Johns Hopkins",
    "Former Faculty · UB & Kaiser",
    "Forbes Business Council",
    "QME · California",
];

export const PUBLICATIONS = [
    "Forbes",
    "JAMA Pediatrics",
    "Washington Times",
    "MedShadow",
    "SingleCare",
    "The Flowspace",
    "Women of Influence+",
];

export const APPOINTMENTS_DATA = [
    {
        title: "Initial Evaluation",
        description: "Comprehensive intake, review of medical history, lifestyle analysis, and custom care plan formulation.",
        duration: "90 minutes",
        cost: "$795",
    },
    {
        title: "Initial Evaluation (Complex Diagnostic)",
        description: "Specialized evaluation incorporating targeted screenings for autism spectrum, neurodivergence, or complex co-occurring conditions.",
        duration: "120 minutes",
        cost: "$1,195",
    },
    {
        title: "Follow-Up Appointment",
        description: "Brief check-in, care plan adjustments, medication management, and symptom monitoring.",
        duration: "25 minutes",
        cost: "$295",
    },
    {
        title: "Follow-Up Appointment (Extended)",
        description: "Integrative modalities coaching, mindfulness practices, therapeutic check-in, or detailed nutritional guidance.",
        duration: "50 minutes",
        cost: "$495",
    },
    {
        title: "Initial Consultation",
        description: "Brief meet-and-greet discovery session to discuss clinical goals and confirm practice alignment.",
        duration: "15 minutes",
        cost: "Free",
    },
];

export const QME_STEPS = [
    {
        icon: withBasePath("/icons/scheduling.png"),
        title: "Scheduling an Evaluation",
        description: "Evaluations can be scheduled by contacting the MindClaire office directly by phone or through the referral contact listed on this page. Referring attorneys, adjusters, or applicants should submit the medical-legal referral along with any case identifiers before a date is confirmed. Appointment availability varies by caseload.",
    },
    {
        icon: withBasePath("/icons/appointment.png"),
        title: "Pre-Appointment Info",
        description: "Evaluees and referring parties should prepare the following ahead of the appointment: a government-issued photo ID, any prior psychiatric or medical records relevant to the claim, prior evaluation reports if one has already been performed, and any specific medical-legal questions the referring party needs addressed in the report.",
    },
    {
        icon: withBasePath("/icons/report-turnaround.png"),
        title: "Report Turnaround",
        description: "Reports are typically completed within [X] business days of the evaluation, in keeping with California Division of Workers' Compensation requirements.",
    },
    {
        icon: withBasePath("/icons/attorneys.png"),
        title: "For Attorneys & Adjusters",
        description: "Dr. Ritu accepts referrals from attorneys and claims administrators for independent psychiatric evaluations related to workers' compensation claims. Records and referral requests can be directed to the office in advance of scheduling.",
    },
];

export const PUBLICATIONS_DATA = [
    {
        title: "An Update on Pharmacotherapy of Autism Spectrum Disorder in Children and Adolescents.",
        subtitle: "Ritu Goel, Ji Su Hong, Robert L. Findling, Na Young Ji.",
        description: "International Review of Psychiatry, 2018.",
    },
    {
        title: "The Delirious Substance Abuser.",
        subtitle: "Leo RJ, Goel Ritu.",
        description: "Current Psychiatry, 2012.",
    },
    {
        title: "Postgraduate Psychiatric Training and Education in the UK: A Search for Evidence.",
        subtitle: "Leo RJ, Goel Ritu.",
        description: "Current Psychiatry, 2012.",
    }
];

export const ACADEMIC_APPOINTMENTS = [
    {
        icon: withBasePath("/icons/university.png"),
        title: "Johns Hopkins University School of Medicine",
        description: "Clinical Faculty & Training Legacy",
    },
    {
        icon: withBasePath("/icons/award.png"),
        title: "Kennedy Krieger Institute",
        description: "Developmental Psychiatry & Behavioral Care Collaborations",
    },
    {
        icon: withBasePath("/icons/shield.png"),
        title: "Kaiser Permanente, SCPMG Mental Health",
        description: "Clinical Integration & Regional Care Systems",
    },
    {
        icon: withBasePath("/icons/book-open.png"),
        title: "University at Buffalo School of Medicine",
        description: "Residency, Fellowship, and Assistant Clinical Instructor",
    },
];

export const ENGAGEMENTS_DATA = [
    {
        title: "Contributing Member",
        subtitle: "Forbes Business Council",
        description: "Contributing member, Forbes Business Council, writing on healthcare leadership, workplace wellness, and the responsible use of AI",
    },
    {
        title: "Roundtable Lead Facilitator",
        subtitle: "Forbes Business Council Leadership Forum",
        description: "Forbes Business Council Roundtable, on cultivating growth mindset and mental resilience in leadership",
    },
    {
        title: "Charter Member",
        subtitle: "TiE SoCal",
        description: "Charter member, TiE SoCal",
    },
    {
        title: "Charter Member",
        subtitle: "TiE SoCal",
        description: "Charter member, TiE SoCal",
    },
];

export const CREDENTIALS_TRAINING = [
    {
        image: withBasePath("/images/credential-1.png"),
        title: "Double Board-Certified Child, Adolescent & Adult Psychiatrist",
    },
    {
        image: withBasePath("/images/credential-2.png"),
        title: "Principal Investigator & Sub-Investigator: Pediatric Psychiatric Clinical Trials",
    },
    {
        image: withBasePath("/images/credential-3.png"),
        title: "Forbes Business Council Member & Contributor",
    },
    {
        image: withBasePath("/images/credential-4.png"),
        title: "Qualified Medical Evaluator (QME): California DWC",
    },
    {
        image: withBasePath("/images/credential-5.png"),
        title: "Distinguished Fellow (DFAACAP): American Academy of Child & Adolescent Psychiatry",
    },
];