import { withBasePath } from "@/utils/basePath";

export const PARENTS_CAREGIVERS = [
    {
        image: withBasePath("resource/caregivers-01.webp"),
        title: "Managing Aggression & Self-Injury: Practical Tools for Caregivers",
        ul: [
            "Know the Triggers: Identify causes like sensory overload, frustration, or changes.",
            "Build Safe Spaces: Use schedules, calm corners, and headphones to help regulation.",
            "React Calmly: Stay calm, give clear directions, and validate feelings while reducing triggers.",
        ],
        href: "/pdf/jeena-presentation.pdf",
    },
    {
        image: withBasePath("/resource/caregivers-02.webp"),
        title: "Understanding Mental Health in Children and Teens",
        ul: [
            "A guide to recognizing early signs of anxiety, depression, ADHD, and autism spectrum disorders in children.",
            "Practical strategies for supporting emotional well-being at home.",
            "When to seek professional help.",
        ],
        href: "https://www.nimh.nih.gov/health/topics/child-and-adolescent-mental-health",
    },
    {
        image: withBasePath("/resource/caregivers-03.webp"),
        title: "Managing Screen Time & Digital Well-Being",
        ul: [
            "How excessive screen time impacts children’s mental health.",
            "Creating a balanced tech environment at home.",
            "Family-friendly digital detox strategies.",
        ],
        href: "https://www.aap.org/en/patient-care/media-and-children/",
    },
    {
        image: withBasePath("/resource/caregivers-04.webp"),
        title: "Building Emotional Resilience in Kids",
        ul: [
            "Teaching emotional regulation and stress management.",
            "Encouraging positive self-talk and coping skills.",
            "Activities to strengthen parent-child communication and trust.",
        ],
        href: "https://childmind.org/article/foster-resilience-kids/",
    },
    {
        image: withBasePath("/resource/caregivers-05.webp"),
        title: "Helping Your Child Navigate Anxiety",
        ul: [
            "Simple exercises to manage anxious thoughts.",
            "How to introduce mindfulness and relaxation techniques.",
            "Books and resources for children struggling with anxiety.",
        ],
        href: "https://jamanetwork.com/journals/jamanetworkopen/fullarticle/2824286",
    },
];

export const PATIENTS = [
    {
        image: withBasePath("resource/patients-01.webp"),
        title: "Self-Care Toolkit for Mental Wellness",
        ul: [
            "Daily habits that promote emotional balance and resilience.",
            "The importance of sleep, exercise, and nutrition in mental well-being.",
            "Journaling prompts and mindfulness exercises.",
        ],
        href: "https://mhanational.org/resources/taking-good-care-of-yourself/",
    },
    {
        image: withBasePath("/resource/patients-02.webp"),
        title: "Medication & Therapy Guide",
        ul: [
            "Understanding different therapy options: CBT, DBT, integrative psychiatry, and more.",
            "What to expect from medication: benefits, side effects, and common myths.",
            "Questions to ask your psychiatrist or therapist.",
        ],
        href: "https://www.nimh.nih.gov/health/topics/mental-health-medications",
    },
    {
        image: withBasePath("/resource/patients-03.webp"),
        title: "Mindfulness & Relaxation Techniques",
        ul: [
            "Breathing exercises for stress relief.",
            "Guided meditation practices for focus and calmness.",
            "Visualization and grounding techniques for anxiety management.",
        ],
        href: "https://www.mayoclinic.org/tests-procedures/meditation/in-depth/mindfulness-exercises/art-20046356",
    },
];

export const RESOURCE_GROUPS = [
    {
        title: "Mindfulness & Relaxation Techniques",
        items: [
            {
                image: withBasePath("/resource/988.webp"),
                title: "988 Suicide & Crisis Lifeline - Call or text 988 for 24/7 free, confidential support",
                href: "https://988lifeline.org/",
            },
            {
                image: withBasePath("/resource/crisis.webp"),
                title: "Crisis Text Line - Text HOME to 741741 for free crisis support via text",
                href: "https://www.crisistextline.org/",
            },
            {
                image: withBasePath("/resource/namicalifornia.webp"),
                title: "NAMI Helpline – 1-800-950-NAMI (6264) for mental health support",
                href: "https://www.nami.org/",
            },
            {
                image: withBasePath("/resource/samhsa.webp"),
                title: "SAMHSA Helpline – 1-800-662-HELP (4357) for substance use and mental health services",
                href: "https://mhanational.org/get-involved/contact-us/",
            },
            {
                image: withBasePath("/resource/psi.webp"),
                title: "Postpartum Support International (PSI) – 1-800-944-4773 for maternal mental health support",
                href: "https://postpartum.net/",
            },
        ],
    },
    {
        title: "Autism Resources",
        items: [
            {
                image: withBasePath("/resource/autism-society.webp"),
                title: "Autism Society of America – Advocacy & education",
                href: "https://autismsociety.org/",
            },
            {
                image: withBasePath("/resource/autism-speaks.webp"),
                title: "Autism Speaks – Diagnosis & therapy guidance",
                href: "https://www.autismspeaks.org/",
            },
            {
                image: withBasePath("/resource/asan.webp"),
                title: "ASAN – Autistic-led advocacy",
                href: "https://autisticadvocacy.org/",
            },
            {
                image: withBasePath("/resource/oar.webp"),
                title: "OAR – Research-driven autism support",
                href: "https://researchautism.org/",
            },
            {
                image: withBasePath("/resource/disability.webp"),
                title: "Disability Advice",
                href: "https://disabilityadvice.org/child-disability/",
            },
        ],
    },
    {
        title: "ADHD Resources",
        items: [
            {
                image: withBasePath("/resource/chadd.webp"),
                title: "CHADD – ADHD education & support",
                href: "https://www.chadd.org/",
            },
            {
                image: withBasePath("/resource/additude.webp"),
                title: "ADDitude Magazine – Expert strategies for ADHD",
                href: "https://www.additudemag.com/",
            },
            {
                image: withBasePath("/resource/understood.webp"),
                title: "Understood.org – ADHD & learning support for parents",
                href: "https://www.understood.org/",
            },
        ],
    },
    {
        title: "Parenting & Family Support",
        items: [
            {
                image: withBasePath("/resource/child-mind.webp"),
                title: "Child Mind Institute – Parenting & child development resources",
                href: "https://childmind.org/",
            },
            {
                image: withBasePath("/resource/zero-to-three.webp"),
                title: "Zero to Three – Early childhood mental health support",
                href: "https://www.zerotothree.org/",
            },
            {
                image: withBasePath("/resource/parent-to-parent.webp"),
                title: "Parent to Parent USA – Peer support for families",
                href: "https://www.p2pusa.org/",
            },
            {
                image: withBasePath("/resource/trevor-project.webp"),
                title: "The Trevor Project – LGBTQ+ youth crisis support",
                href: "https://www.thetrevorproject.org/",
            },
        ],
    },
    {
        title: "Sleep & Wellness Resources",
        items: [
            {
                image: withBasePath("/resource/national-sleep.webp"),
                title: "National Sleep Foundation – Sleep health guidance",
                href: "https://www.thensf.org/",
            },
            {
                image: withBasePath("/resource/calm.webp"),
                title: "Calm – Guided meditation & relaxation",
                href: "https://www.calm.com/",
            },
            {
                image: withBasePath("/resource/headspace.webp"),
                title: "Headspace – Mindfulness exercises",
                href: "https://www.headspace.com/",
            },
            {
                image: withBasePath("/resource/yoga.webp"),
                title: "Yoga for Mental Health – The benefits of yoga for wellness",
                href: "https://www.yogajournal.com/",
            },
        ],
    },
];