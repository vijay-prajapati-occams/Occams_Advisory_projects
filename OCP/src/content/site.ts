// Site-wide content copied verbatim from https://occamscapital.com/ (audited 2026-10-28).

export const SITE_URL = 'https://occamscapital.com';

/** Value of the original <title> suffix / og:site_name (note the trailing space is in the original). */
export const SITE_NAME = 'Independent Investment Bank ';

export type NavItem = { label: string; href: string; children?: NavItem[] };

export const primaryNav: NavItem[] = [
  { label: 'About', href: '/about/' },
  {
    label: 'Our Services',
    href: '/our-services/',
    children: [
      { label: 'Debt Capital Advisory', href: '/debt-capital-advisory/' },
      { label: 'SMB M&A and Strategic Advisory', href: '/smb-ma-and-strategic-advisory/' },
      { label: 'Principal Investing', href: '/principal-investing/' },
    ],
  },
  { label: 'Our Team', href: '/our-team/' },
  { label: 'Contact', href: '/contacts/' },
];

export const contact = {
  company: 'Occams Capital Partners LLC',
  addressLines: [
    'Occams Capital Partners LLC',
    '(At Rockefeller Center)',
    '1270 Ave of the Americas, 7th Fl -1150',
    'New York, NY 10020',
    'United States',
  ],
  email: 'team@occamscapital.com',
  linkedin: 'https://www.linkedin.com/company/occamscapital/',
  mapEmbed:
    'https://maps.google.com/maps?t=m&output=embed&iwloc=near&z=16&q=1270+Ave+of+the+Americas%2CNew+York%2C+NY+10020+United+States',
};

/** Footer regulatory disclosure. Text must not be altered without compliance sign-off. */
export const disclosureLinks = {
  baSecurities: 'http://www.basecuritiesllc.com/',
  finra: 'http://www.finra.org/',
  // The original http:// URL does not respond; the https:// version is the same destination.
  sipc: 'https://www.sipc.org/',
  brokerCheck: 'https://brokercheck.finra.org/',
};

export const intro =
  'We are an independent investment banking and merchant banking firm specializing in providing';
export const introLine2 =
  'strategic advisory and capital markets services to help our clients succeed and to maximize shareholder value';
