NewBB 5.1.0 RC1
===============
14 December 2026

Create discussion forums with group permissions, moderated topics, attachments and optional polls.

Requires PHP 8.2 or later and XOOPS 2.5.11 or later.
Use a database supported by your XOOPS installation.

Installation and updates
------------------------
1. Use a test site for this release candidate. Before an update, back up
   the database, module directory and uploads. Test restoring them together.
2. Extract the ZIP. Rename the folder containing xoops_version.php to
   newbb and place it under the site's modules directory. Check that
   modules/newbb/xoops_version.php exists without an extra directory.
3. In Administration, open System > Modules. Install NewBB on a new site
   or update the existing module. Do not uninstall it to perform an update.
4. Review preferences and group permissions. Clear the caches through
   System > Maintenance and test with a non-administrator account.

Import sample data only on a disposable site. The import can replace
existing content and permissions. Skip it when testing an upgrade with
a populated database.

Forum permissions
-----------------
The installer creates a starter forum. With no saved permission template,
guests can enter and read that forum. Other new forums start with no guest
rights. Webmasters have all rights. Registered Users can enter, view, start
topics, reply, edit their own posts, vote, use attachments and signatures,
print and post directly without waiting for approval.

Open the permission template from the notice on the NewBB administration
page. Saving the template replaces the built-in defaults, including for
groups left unchecked. Applying it to a forum changes that forum's rights.
Review module, category and forum permissions with a regular member and a
guest before opening the site.

Optional features
-----------------
For polls, install and activate XoopsPoll 2.0.1 or later. Select the poll
module in NewBB preferences. NewBB 5.1.0 needs no replacement forum files.
For PDF output, NewBB looks for TCPDF at
XOOPS_TRUST_PATH/vendor/tecnickcom/tcpdf/tcpdf.php.

When upgrading, preserve custom theme overrides separately and compare
them with the supplied templates. For very old installations, check the
migration steps for your starting version on a disposable copy first.

See docs/changelog.txt for the release history.
https://github.com/mambax7/newbb/issues
