# NewBB 5.1.2

Create discussion forums with group permissions, moderated topics, attachments and optional polls.

**Requires PHP 8.2 or later and XOOPS 2.7.5 or later.**

## 5.1.2 Final

This release contains important security improvements and repairs the update of 5.1.1. We recommend that every site with NewBB updates soon.

## 5.1.0 Final

English and Arabic Harbor Photo Club samples are available on the administration dashboard. Named guests display their names and unnamed guests use the site label. Install the matching XOOPS 2.7.5 theme updates and refresh any custom NewBB moderation form overrides before using them.

[Releases](https://github.com/mambax7/newbb/releases)

## Installation

Extract the source ZIP and rename the directory containing `xoops_version.php` to `newbb`. Place it in `htdocs/modules/` and install or update **NewBB** in System → Modules. Back up your database and uploads before updating. Import sample data only on a disposable site because it can replace existing data.

[Installation and configuration](docs/readme.txt) · [Release history](CHANGELOG.md) · [License](LICENSE)

## Changes in RC2

- Require XOOPS 2.7.5 or later and stop installation on older versions before changing any tables.
- Restore keyword and author searches, date and topic filters, and global and forum-specific moderation.
- Include unread posts without a read marker and repair forums with missing or invalid parents.
- Restore cascading cleanup when deleting forums, topics and posts.

## Changes in RC1

- Apply built-in forum permissions until an administrator saves a template. Registered users can post directly. Guests can read the starter forum only by default.
- Show the effective defaults in administration and the installation log. Respect saved templates, including groups left out of the template.
- Use the installed module ID for sample permissions. Keep temporary attachments available while a post is being written.
- Support polls with XoopsPoll 2.0.1 or later and correct poll voting.
- Restore PHP 8.2 compatibility and correct the Userlog integration signature.

## Testing

The PHP 8.2 unit suite on XOOPS 2.7.5 RC2 reproduced the RC1 results. Of 267 tests, 6 passed, 216 were incomplete, 44 had errors and 1 failed. The earlier live forum permission and attachment checks passed on RC1.

[Report a security concern privately](https://github.com/mambax7/newbb/security/advisories/new). Keep sensitive details out of public issues.

[Report a bug](https://github.com/mambax7/newbb/issues) with your module, XOOPS, PHP and database versions, the affected user group, and steps to reproduce it.

[Module tutorial](https://xoops.gitbook.io/newbb-tutorial/) · [Translations](https://github.com/XoopsLanguages) · [XOOPS](https://xoops.org/)
