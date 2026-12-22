# Reference sites: off-white page background + strong typography

Measured on 22 Dec 2026 with headless Chrome via Playwright at 1440×900. Cookie banners were dismissed where the script found an "accept" button. Screenshots are only for studying layout and type. We take principles, not content, photos, logos or code.

Method notes:
- "Body bg" is the first opaque background found on `body`, or the dominant colour sampled across the first viewport when `body` is transparent.
- Every site has a full-bleed hero photo or video, so the off-white mostly shows below the hero. Each site has a second screenshot, scrolled 900px, showing it (`*-below-fold.png`).
- The `h1` is the hero headline, which is white on an image on most of these sites. Sizes are px.
- Contrast ratios are body text colour on body bg.

## Working references

| # | Site | Body bg | Body text / contrast | Body font, size / line-height | h1 font, size | Accent | Screenshots | Principle we take (not their content) |
|---|---|---|---|---|---|---|---|---|
| 1 | https://www.freshfields.com/ | `#f9f8ed` (warm cream). Section background; `body` itself is transparent. | `#000000` on `#f9f8ed` = 19.7:1 | FreshfieldsText, 16px / 24px (p 17px) | FreshfieldsHeadline (serif), 56px, w400. Section h2 "Our latest news" is 64px. | Peach `#ffc19d` (search button). Black pills and buttons. | `ref-1-freshfields-1440.png`, `ref-1-freshfields-1440-below-fold.png` | A warm cream canvas with true-black text keeps very high contrast without the glare of pure white, and one huge serif heading sets the hierarchy. |
| 2 | https://www.nortonrosefulbright.com/ | `#f7f6f5` (warm gray). On `body` itself. | `#1c1b1f` on `#f7f6f5` = 15.9:1 | neulis-sans, **19px** / 26.6px | utopia-std (serif), 120px, w400, white on a red hero | Brand red (`#dd2728`, used for stat numerals and CTAs). Deep aubergine `#281536` panels. | `ref-2-nrf-1440.png`, `ref-2-nrf-1440-below-fold.png` | A 19px sans body at 1.4 line-height, giant serif display type and red used only for numbers and CTAs give a clear hierarchy on a warm-gray page. |
| 3 | https://www.stevens-bolton.com/ | `#fffbf2` (cream). On `body` itself. | `#294a73` (navy, not black) on `#fffbf2` = 8.8:1 | mundial-narrow-variable, 16px / 24px. Intro paragraph 22px / 33px at weight 300. | No `h1`. The hero headline is about 40px, bright green on a photo. | Navy `#294a73`, green `#0de374`, light blue `#0056a7` | `ref-3-stevensbolton-1440.png`, `ref-3-stevensbolton-1440-below-fold.png` | Navy text on cream instead of black gives a softer but still AA-plus reading experience, and a large 1.5 line-height lead paragraph makes the intro easy to read. |
| 4 | https://www.sullcrom.com/ | `#fffbf3` (cream). Secondary card panels `#efece6`. | `#000000` on `#fffbf3` = 20.4:1 | FFMartinaPlantijn (serif) body, 16px / 24px. UI and meta text in FFGraphik sans, 16px / 22px. | FFMartinaPlantijn Light, 58px, w500, white on a hero image | Almost none. Black and cream, with colour coming only from imagery. | `ref-4-sullcrom-1440.png`, `ref-4-sullcrom-1440-below-fold.png` | A cream page with slightly darker `#efece6` cards, black rules and serif headings over a sans UI layer gives hierarchy through tone and type alone, with no accent colour. |
| 5 | https://www.sidley.com/ | `#f9f9f9` (neutral off-white). On `body` itself. | `#333333` on `#f9f9f9` = 12.0:1 | avenir-lt-pro (sans) for UI, 16px / 22px. Paragraphs in kepler-std (serif), 18px, `#344659`. | Hero headline in kepler-std-display (serif), 71px. The `h1` element itself is empty and 32px. | Terracotta `#b55746` (Read More button), gold progress bar | `ref-5-sidley-1440.png`, `ref-5-sidley-1440-below-fold.png` | Pairing a serif for reading with a sans for navigation, on a neutral `#f9f9f9` page with one muted terracotta accent, gives a calm and clear hierarchy. |
| 6 | https://www.hlk-ip.com/ (IP specialist) | `#f5f7f8` (cool tint). On `body` itself. | `#000000` on `#f5f7f8` = 19.5:1 | CentraNo2 (geometric sans), 16px / 18.4px | CentraNo2, 120px, **w300**, white on a mint gradient | Mint `#00dfba` | `ref-6-hlk-1440.png`, `ref-6-hlk-1440-below-fold.png` | An IP-firm example of a very light, big geometric sans heading with one signature accent colour and a cool off-white page. |

Caveat on #6: the first viewport is a full mint gradient. The off-white (`#f5f7f8`) is the body colour and only blends in lower down, and the lower area looks slightly gray-blue. It is the weakest match for "off-white page", but it is the only IP-specialist firm I found with a tinted page.

## Sites from your list that were tried

| Site | Result |
|---|---|
| https://tovarnyj-znak.ru/ | Opens. Body bg is `#ffffff`, so it does not qualify. DINPro 17px, h1 DINPro-Condensed 70px/600 uppercase, text `#1e293f`, muted blue and green accents (`#81a3be`, `#9fc386`). |
| https://www.gorodissky.com/ | Opens. `body` bg is transparent, so the page is white. Inter Tight 16px, h1 HeliosCond 45px, accent orange `#ff7200`. Does not qualify. |
| https://www.oblon.ru/ | Not reachable (`ERR_CONNECTION_CLOSED`). |
| https://zuykov.com/ | Opens. Body bg is `#fefeff`, effectively white, so it does not qualify. Inter and PT Sans, h1 62px, accent blue `#1b3eba`. |
| https://www.petrovich.ru/ | Skipped. It is retail, not legal. |
| https://www.linzner.de/en/ | Certificate error (`ERR_CERT_AUTHORITY_INVALID`). |
| https://www.bird-bird.com/ | Opens. Body bg is `#ffffff`, h1 "Publico Roman" 60px. Does not qualify. |
| https://www.knm-group.ru/ | Not reachable (`ERR_CONNECTION_CLOSED`). |
| https://www.pgplaw.ru/ | Opens. Body bg is `#ffffff`, Geometria 17px, accent purple `#92278f`. Does not qualify. |
| https://sabaev.ru/ | Not reachable (`ERR_CONNECTION_CLOSED`). |

Extra firms checked and replaced:
- White backgrounds: Mewburn Ellis, Withers, Slaughter and May, Marks & Clerk, Dehns, Boult, Hogan Lovells, Kennedys, Jones Day, Latham.
- Taylor Wessing and Bristows returned 403 at first. Taylor Wessing loaded with a browser-like user agent, but its page is white.
- Carpmaels & Ransford (`#f6f6f5`) and Potter Clarkson (`#f5f5f5`) have an off-white `body`, but their home pages are dark photo and video heroes. I dropped Potter Clarkson as a poor reference. Carpmaels began returning 403 when I changed the user agent, so I dropped it too.
- Gowling WLG and Dentons show an off-white banner and section only. Clifford Chance's body is `#dcdcdc`, which is too gray.
- The first-batch IP firms had no off-white page, and no Russian firm I could reach had one. I found no Russian or Russian-language firm with an off-white page.

## What the six sites share

- The off-white is warm cream or neutral (`#f7f6f5`, `#f9f8ed`, `#fffbf2`, `#fffbf3`, `#f9f9f9`), roughly 97–99% lightness, with text from `#000` to a tinted navy.
- Body text is 16–19px. Lead paragraphs are 18–22px.
- Headings use a serif (Freshfields, NRF, Sullivan & Cromwell, Sidley) or a light geometric sans (HLK). The reading text is sans or serif at a clearly lower weight.
- There is one accent colour used sparingly (red, peach, terracotta, mint, green). Panels use a slightly darker off-white (`#efece6`) rather than borders.
