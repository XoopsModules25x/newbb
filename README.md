# NewBB 5.1.0 RC1

Create discussion forums with group permissions, moderated topics, attachments and optional polls.

**Requires PHP 8.2 or later and XOOPS 2.5.11 or later.** This release candidate is intended for testing.

## Installation

Extract the source ZIP and rename the directory containing `xoops_version.php` to `newbb`. Place it in `htdocs/modules/` and install or update **NewBB** in System → Modules. Back up your database and uploads before updating. Import sample data only on a disposable site because it can replace existing data.

[Installation and configuration](docs/readme.txt) · [Release history](CHANGELOG.md) · [License](LICENSE)

## Changes in RC1

- Apply built-in forum permissions until an administrator saves a template. Registered users can post directly. Guests can read the starter forum only by default.
- Show the effective defaults in administration and the installation log. Respect saved templates, including groups left out of the template.
- Use the installed module ID for sample permissions. Keep temporary attachments available while a post is being written.
- Support polls with XoopsPoll 2.0.1 or later and correct poll voting.
- Restore PHP 8.2 compatibility and correct the Userlog integration signature.

## Testing

Tested on XOOPS 2.7.5 RC1 with PHP 8.2. Live forum permission and attachment checks passed. The PHPUnit suite remains mostly incomplete and has outstanding errors and one failure. Separate testing on XOOPS 2.5.11.5 is pending.

[Report a security concern privately](https://github.com/mambax7/newbb/security/advisories/new). Keep sensitive details out of public issues.

[Report a bug](https://github.com/mambax7/newbb/issues) with your module, XOOPS, PHP and database versions, the affected user group, and steps to reproduce it.

[Module tutorial](https://xoops.gitbook.io/newbb-tutorial/) · [Translations](https://github.com/XoopsLanguages) · [XOOPS](https://xoops.org/)
