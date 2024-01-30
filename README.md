# Default theme for AlmaDL OMP3.4

Child of the default theme, it carries a few adjustments and customization.

*Note: current dev version for OMP3.4, other branches for OJS versions*

## Main features -- ToDo

- AdditionalHomeContent in its former position (OJS2)
- add classes and iDs to issue TOC and archive to allow more customization to each issue
- (a rudimental) solution to show a warning into the editorial backend
- new theme option: adjust base font size
- render html in titles on article page (temporary solution)
- move author bios inside authors list, with an expandable div
- show copyright policy in article only if there is no article level copyright info
- issue summary: issue series does not get demoted if issue title is available
- htmlGalley: load basic style for articles in html
- frontend stylesheet:
  - default AlmaDL colors
  - bigger heading img in desktop view
  - default AlmaDL footer styling
  - style for a (custom) editorial team page
  - additional icons to frontend
  - several minor changes to padding & co
  - hide/remove vertical framing elements
  - size and border of issue covers
  - NavMenu button (small screens) on the right side
- fixes:
  - style: fix overflow bug in Search button
  - fix style of TOC when a section doesn't display title
