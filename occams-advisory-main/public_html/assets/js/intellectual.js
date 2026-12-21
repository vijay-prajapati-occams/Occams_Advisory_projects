const intellectual = [{
        id: 1,
        image: "./assets/images/card-icons/intellactual_thinking/ownership_icon.svg",
        title: "Ownership",
        description: "Ownership means taking accountability for the outcomes of our actions. At Occams, people are empowered to decide, act, and own results end-to-end. When everyone embraces responsibility and follow-through, outcomes improve, and our values come to life. This is how the work gets done, and it's a defining trait of our culture.",
    },
    {
        id: 2,
        image: "./assets/images/card-icons/intellactual_thinking/clarity_icon.svg",
        title: "Clarity",
        description: "Our teams value clarity: shared goals, simple plans, and open signals. We state the why, define the what, and make the how and who explicit. Decisions get documented, risks surface early, and ambiguity that slows teams gets removed. Clear language, honest metrics, and candid feedback keep everyone aligned and prevent surprises. When plans change, communication moves first.",
    },
    {
        id: 3,
        image: "./assets/images/card-icons/intellactual_thinking/connection_icon.svg",
        title: "Connection",
        description: "At Occams, connection is built through trust, curiosity, and genuine care. We listen first, assume positive intent, and communicate with empathy. Celebrate differences, include every voice, and collaborate across disciplines and borders. Strong relationships power better ideas, faster execution, and enduring impact, for our people, our clients, and the communities around us.",
    },
    {
        id: 4,
        image: "./assets/images/card-icons/intellactual_thinking/appreciation_icon.svg",
        title: "Appreciation",
        description: "Appreciation is fuel, not frosting. We notice effort and outcomes, say thank you often, and make praise specific, timely, and public. Celebrate progress, not just finishes. Recognition at Occams is fair and inclusive; it’s tied to impact, not favoritism. Honest feedback and equitable rewards keep motivation real and sustainable.",
    },
    {
        id: 5,
        image: "./assets/images/card-icons/intellactual_thinking/manage_icon.svg",
        title: "Manage",
        description: "At Occams, the standard is to manage by priorities, not theatrics. We set clear goals, define owners, and plan within real constraints. Track inputs and outcomes, review on a steady cadence, and adjust fast. Separate signal from noise, make trade-offs explicit, and align resources accordingly. Discipline in decisions, time, and follow-through turns intent into results.",
    },
    {
        id: 6,
        image: "./assets/images/card-icons/intellactual_thinking/serve_icon.svg",
        title: "Serve",
        description: "Service starts with creating real customer value, loyalty, and trust. We begin with needs, not assumptions. Design simple experiences and remove friction end-to-end. Repeat business gets earned by delivering consistently, owning mistakes, and making things right. Service is a habit: listen, act, measure, improve.",
    }
];

renderCards("intellectual", intellectual)

// let resizeTimer;
// window.addEventListener("resize", () => {
//     clearTimeout(resizeTimer);
//     resizeTimer = setTimeout(() => {
//         renderCards("intellectual", intellectual)
//     }, 200);
// });
