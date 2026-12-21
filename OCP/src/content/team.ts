// Team members and biographies, copied verbatim from the original Our Team page
// (card captions and the bio pop-ups). The pop-up for "Leonard Rodman" on the original
// contained placeholder Lorem Ipsum text, had no trigger and is intentionally omitted.

export type TeamMember = {
  name: string;
  role: string;
  popupRole: string;
  /** The original reserved extra height for this two-line role in the pop-up. */
  roleTall: boolean;
  photo: string;
  linkedin: string;
  email: string | null;
  /** Anupam and David's pop-ups label the LinkedIn link "Follow on Linked In". */
  followText: boolean;
  /** Paragraphs as trusted HTML copied from the original (line breaks and disclosure links). */
  bioHtml: string[];
};

export const team: TeamMember[] = [
  {
    "name": "Aashish Makkar",
    "role": "President & Head of Investment Banking",
    "popupRole": "President & Head of Investment Banking",
    "roleTall": false,
    "photo": "/assets/team/aashish-makkar.jpg",
    "linkedin": "https://www.linkedin.com/in/aashishmakkar/",
    "email": "aashish.makkar@occamscapital.com",
    "followText": false,
    "bioHtml": [
      "Aashish brings over 20 years of executive experience to Occams Capital Partners’ leadership team. As Head of Investment Banking, he oversees client service and transaction execution across the firm and leads firm’s Debt Capital Advisory practice.",
      "Aashish joined Occams Capital Partners from EA Markets, where he was responsible for developing new client relationships and overseeing strategic finance advisory and capital markets transaction execution. Previously, he held leveraged finance and capital markets advisory roles at Ondra Partners, UBS and Credit Suisse. He holds an MBA from The Fuqua School of Business at Duke University and a Bachelor’s degree in Mechanical Engineering from Maharishi Dayanand University in India.<br />Aashish lives in Princeton, NJ with his wife and two children.",
      "Aashish is Registered Representative of <a href=\"http://www.basecuritiesllc.com\" rel=\"noopener noreferrer\" target=\"_blank\">BA Securities, LLC,</a> member <a href=\"http://www.finra.org\" rel=\"noopener noreferrer\" target=\"_blank\">FINRA</a>, <a href=\"https://www.sipc.org/\" rel=\"noopener noreferrer\" target=\"_blank\">SIPC</a>"
    ]
  },
  {
    "name": "Ramki Ramanarayanan",
    "role": "Managing Director & Head of Strategic Advisory",
    "popupRole": "Managing Director & Head of Strategic Advisory",
    "roleTall": true,
    "photo": "/assets/team/ramki-ramanarayanan.jpg",
    "linkedin": "https://www.linkedin.com/in/ramki-ramanarayanan-a629a5/",
    "email": "ramki.ramanarayanan@occamscapital.com",
    "followText": false,
    "bioHtml": [
      "Ramki has over 20 years of experience in investment banking, private equity, and as C-Level executive. Ramki leads Strategic Advisory efforts at Occams Capital with a demonstrated track record of over $2 billion in closed transactions. Ramki’s previous experience includes CEO at CHC Wellbeing, investment banking at Wells Fargo Securities and Robert W. Baird & Co., and private equity investing at Current Capital.",
      "Ramki holds an undergraduate degree in production engineering and an MBA from the Fuqua School of Business at Duke University. Ramki’s current and previous non-profit affiliations include Child Rights & You, Teach for America, Working In The Schools and homelessness relief in Chicago. Ramki and his wife live in Chicago, where they enjoy balancing intense work life with solitude in nature."
    ]
  },
  {
    "name": "Anupam Satyasheel",
    "role": "Strategic Advisor",
    "popupRole": "Strategic Advisor",
    "roleTall": false,
    "photo": "/assets/team/anupam-satyasheel.jpg",
    "linkedin": "https://www.linkedin.com/in/anupamsatyasheel/",
    "email": null,
    "followText": true,
    "bioHtml": [
      "Anupam founded Occams Advisory, a global financial and professional services firm, in 2011 and has served as the CEO since 2012. Anupam has advised many CEOs and boards. Under his leadership, Occams has achieved exceptional results for its clients across industries and geographies. Prior to founding Occams, Anupam spent over half a decade on Wall Street with names like Barclays, Merrill Lynch, Scotia Capital et al.",
      "Anupam lives and works from Long Beach, CA with his physician wife and two boys. He spends his evenings balancing professional after-hours with baseball and golf with his boys, culinary experiments with his family and deep dive into books on growth, success, and astrophysics. Anupam also serves on the boards of Child Literacy and The Blossom Project, charities dedicated to providing educational opportunities to children in need."
    ]
  },
  {
    "name": "David King",
    "role": "Strategic Advisor",
    "popupRole": "Strategic Advisor",
    "roleTall": false,
    "photo": "/assets/team/david-king.jpg",
    "linkedin": "https://www.linkedin.com/in/thekingconsulting/",
    "email": null,
    "followText": true,
    "bioHtml": [
      "David exemplifies a leader focused on results and growth, blending strategic acumen with a track record of execution. Currently serving as the Deputy CEO at Occams Advisory, his extensive experience in global banking across Europe laid the foundation for his entrepreneurial journey in the United States. David's lateral thinking adds valuable perspectives to our strategic vision, contributing significantly to our client's growth trajectory.",
      "Residing and operating from Sarasota, Florida, David embraces a multifaceted life. Beyond his professional endeavors, he cherishes his roles as a father to two boys, a devoted husband, a caring son, and an esteemed community leader. David is an avid sports fan and enjoys nothing more than watching his sons from the side of the field. His favorite downtime is spending time in the tranquil stunning waters of the Gulf of Mexico in Florida.<br />"
    ]
  }
];
