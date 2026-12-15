=== TeamTees ===
Contributors: teamtees
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.6.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

The TeamTees scroll-driven landing page, rebuilt as drag-and-drop Elementor widgets.

== Install ==
1. Appearance > Themes > Add New > Upload Theme > teamtees.zip > Install > Activate.
2. Plugins > Add New > install and activate "Elementor" (free is enough).
3. Appearance > TeamTees Setup > "Create TeamTees pages". This makes Home, About, Products,
   Blog and Contact, a sample blog post and the "TeamTees Main" menu, and sets Home as the
   homepage and Blog as the posts page. Pages TeamTees already made are kept with your edits.

== Customise (Appearance > Customize > TeamTees) ==
Header: logo badge (or Site Identity > Logo), button text and link.
Footer & social links: call-to-action box, about text, WhatsApp, address, hours,
Instagram / Facebook / LinkedIn / YouTube / X, copyright, small print, floating WhatsApp.
Section spacing & motion: one equal space above and below every section (desktop and
mobile, live preview), or "one screen tall" sections; smooth scrolling on/off and amount.
Menus: Appearance > Menus (Primary = header, Footer = footer "Pages" column).

== Widgets (Elementor panel > "TeamTees sections") ==
Home sections: Video Scroll Hero, Ticker, Why Us + Numbers, Sideways Cards, Fabrics + Order
Info, Shade Card, Industries Panels, Process Steps, FAQ (with schema), Video Banner,
Quote / Order Sheet, 3D Polo Rail.
For any page: Page Hero, Text + Image, Cards Grid, Contact Details + Map.
For Elementor Canvas pages / Theme Builder: TT Header, TT Footer.

Motion settings per widget (Content tab > "Motion & smoothness"):
Video Scroll Hero: smoothness, scroll length, frame blending.
Sideways Cards: sideways smoothness. 3D Polo Rail: camera smoothness, scroll length.

Links: "{quote}" opens the quote form, "{contact}", "{about}", "{products}", "{blog}" open
those TeamTees pages.

Use each Home section widget once per page (they keep fixed anchors so links work):
#fam Supply, #shades Shades, #proj Industries, #proc Process, #faq FAQ, #quote Quote.

== Business details ==
Appearance > Customize > TeamTees business details: phone, email, address and description,
used for Organization/Service schema and /llms.txt. FAQ and Process widgets output
FAQPage and HowTo schema. SEO features switch off automatically if Yoast, Rank Math or
AIOSEO is active.

== Credits ==
GSAP 3.12.5 and ScrollTrigger (GreenSock standard no-charge license), Lenis 1.1.13 (MIT),
three.js r128 (MIT), bundled in assets/vendor. Fonts: Plus Jakarta Sans and Inter (OFL)
from Google Fonts.

Industry photos: free Unsplash License photos (unsplash.com), hotlinked until saved with
Appearance > TeamTees Setup > "Save industry photos to Media Library". Replace any photo in
the TT Industries Panels widget > Industries > Photo.

Logo: the TeamTees logo is built in (header, footer, favicon, schema). Upload a different one in
Customize > Site Identity > Logo, or tick "Use the text badge" in Customize > TeamTees > Header.
Per-section spacing: Elementor > any TeamTees section > Style > "Section spacing" (top/bottom,
desktop/tablet/mobile). Empty = site-wide spacing from Customize > TeamTees.

Enquiry form: install Contact Form 7. The theme creates the "TeamTees Enquiry" form (name, phone,
email, company, quantity, fabric, shades, size breakdown, delivery, date, logo upload, message) and
shows it in every Quote section. Edit it in Contact > Contact Forms. Widget option: Quote > Order sheet
> Form. Recommended: WP Mail SMTP (reliable email) and Flamingo (keeps enquiries in the dashboard).

v1.5: Shade card is a 26-colour chart (numbered polos, tap to shortlist). No phone numbers are shown
anywhere; contact is WhatsApp only (wa.me/918072539240, set in Customize > TeamTees > Footer).
v1.5.1: Closing banner uses a team polo photo (Image/Video switch in the widget). WhatsApp icon on the Contact card aligned with the others.
v1.5.2: Closing banner grows to 75% of the screen (setting "Banner grows to").
v1.5.3: Shade chart uses the real polo photos from the client colour chart (assets/media/polos).
v1.5.4: Hero scroll video stops at 75% of the video (setting "Video plays up to").
v1.5.5: Hero ends at the 75% point: video, chapters, counter and scroll pin all finish there.
v1.5.6: Hero video start and end points are adjustable (Video starts from / Video ends at).
v1.6.0: Hero is static by default (team photo + text, 01-04 step cards in a row below). The scroll video is still available: Hero widget > Layout > Hero style.
v1.6.1: Step cards show 2 per row on mobile.
