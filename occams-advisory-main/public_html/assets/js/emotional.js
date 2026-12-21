const emotional = [{
        id: 1,
        image: "./assets/images/card-icons/emotional_feeling/outcome_icon.svg",
        title: "Outcome",
        description: "At Occams, the standard is an Outcome Mindset: focus on the output and impact of our actions and our inaction on employees, teams, clients, and the communities served. Every effort gets judged by observable results. Think in terms of measurable outcomes created and improved over time and align intent with goals while holding progress accountable.",
    },
    {
        id: 2,
        image: "./assets/images/card-icons/emotional_feeling/curiosity_icon.svg",
        title: "Curiosity",
        description: "Curiosity means stretching thinking beyond obvious facts to absorb context and understand the impact of what gets done. It's the drive to learn more about our work and its meaning for clients and team. At Occams, curiosity fuels a disciplined commitment to invest time and energy in the pursuit of knowledge. It sharpens judgment, and sharper judgment improves results.",
    },
    {
        id: 3,
        image: "./assets/images/card-icons/emotional_feeling/commitment_icon.svg",
        title: "Commitment",
        description: "We believe commitment is action, not slogans, so we make clear promises and match them with a disciplined, step-by-step process. Hold yourself accountable, measure progress, and learn from both. Guided by our values, ethics, inclusion, and stewardship, the firm builds motivated teams and delivers positive outcomes for clients and society. Wins get shared. Misses get owned.",
    },
    {
        id: 4,
        image: "./assets/images/card-icons/emotional_feeling/anticipation_icon.svg",
        title: "Anticipation",
        description: "At Occams, anticipation means seeing around corners and preparing before urgency arrives. Map scenarios, watch leading indicators, and run premortems to surface risks early. Set triggers, buffers, and clear owners so the team can reposition fast, seize opportunities, and keep momentum pointed in the right direction.",
    },
    {
        id: 5,
        image: "./assets/images/card-icons/emotional_feeling/measure_icon.svg",
        title: "Measure",
        description: "We measure what matters. Metrics define reality and drive behavior, so choose them carefully. Track leading indicators alongside lagging results, with baselines, targets, and owners in place. Avoid vanity counts, instrument the work, and review on a cadence so data informs decisions, not the other way around.",
    },
    {
        id: 6,
        image: "./assets/images/card-icons/emotional_feeling/seek_icon.svg",
        title: "Seek",
        description: "At Occams, seeking means asking better questions, challenging assumptions, and welcoming dissent. We encourage our teams to look for root causes, not convenient stories. Run small experiments, follow the evidence, and change position when the facts change. For us, seeking isn't passive; it's how opportunity gets found, and real progress gets made.",
    }
];

renderCards("emotional", emotional)

// let resizeTimer;
// window.addEventListener("resize", () => {
//     clearTimeout(resizeTimer);
//     resizeTimer = setTimeout(() => {
//         renderCards("emotional", emotional)
//     }, 200);
// });