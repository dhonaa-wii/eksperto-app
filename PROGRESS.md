# EKSPERTO project progress

## 2027-01-02 - Merged into main on GitHub (main)

At the user's request, `feature/job-posts-and-profiles` was merged into `main` and pushed. This completes the unfinished item in the entry below.

Verified: the merge was a fast-forward with no conflicts. Tests were not run again because the code did not change.

## 2027-01-02 - Work since the initial commit pushed to GitHub (feature/job-posts-and-profiles)

At the user's request, all work since the initial commit was committed and pushed to the `feature/job-posts-and-profiles` branch. `main` is unchanged.

Verified: a scan of the changed files found no environment files, keys, or passwords.

Unfinished: the branch is not merged into `main`.

## 2027-01-01 - Overall rating label changed to "reytingsss" (jobseeker.profile)

At the user's request, the Overall rating heading on the job seeker profile now reads "reytingsss". The stars and placeholder text are unchanged.

Changed `jobseeker/profile.blade.php`.

Verified: the 10 `JobSeekerSetupTest` tests pass. The other tests and the browser check were not run again because only this label changed.

## 2027-01-01 - Completed jobs label changed to "kumplitid jobs" (jobseeker.profile)

At the user's request, the Completed jobs heading on the job seeker profile now reads "kumplitid jobs". The icon is unchanged.

Changed `jobseeker/profile-jobs.blade.php` and `JobSeekerSetupTest`.

Verified: the 10 `JobSeekerSetupTest` tests pass. The other tests and the browser check were not run again because only this label changed.

## 2027-01-01 - Profiles centered on the page (jobseeker.profile, employer.profile, employers.show)

At the user's request, the job seeker and employer profiles are centered on the page from 1024 px, with Completed jobs or Posted jobs still on the right. An empty column on the left, as wide as the jobs column, keeps the profile in the middle. The jobs column is now 208 to 336 px wide instead of 40% of the profile, and the page can use up to 96rem. Below 1024 px nothing changed: one full-width column with the jobs last. Visitors and administrators see the same employer layout.

Changed `landing.css`.

Verified: all 87 tests pass and the build includes the fonts. In headless Chrome at 320, 390, 768, 1023, 1024, 1280, 1536, and 1920 px, both profiles were centered and had no page-wide horizontal scroll. Not checked: an employer with posted jobs in the narrower column, the administrator view, a real phone, Firefox, and Safari.

## 2027-01-01 - Job Orders and Completed Projects removed from the top bar (jobseeker/layout.blade.php)

At the user's request, the job seeker top bar and hamburger menu no longer show Job Orders and Completed Projects for now. Both were grey links for modules that are not built yet. Home, Find Jobs, and Applications (still grey) remain. The employer menu did not have these links.

Changed `jobseeker/layout.blade.php`.

Verified: all 87 tests pass. In headless Chrome at 320, 390, 768, 1023, 1024, and 1280 px, the job seeker profile had no page-wide horizontal scroll. Not checked: a real phone, Firefox, and Safari.

## 2027-01-01 - Only completed jobs, on the right of the job seeker profile (jobseeker.profile)

At the user's request, Active jobs is removed and Completed jobs is on the right, in the same place as Posted jobs on the employer profile. Below 1024 px it still comes after the profile details. This replaces the left-side layout in the entry below.

Changed `jobseeker/profile.blade.php`, `jobseeker/profile-jobs.blade.php`, `landing.css`, and `JobSeekerSetupTest`.

Verified: all 87 tests pass and the build includes the fonts. In headless Chrome at 320, 390, 768, 1023, 1024, and 1280 px, the page had no page-wide horizontal scroll. Not checked: a real phone, Firefox, and Safari.

Unfinished: Completed jobs shows only the placeholder text "pleys huldir" until completed jobs are recorded in the system.

## 2027-01-01 - Active and completed jobs on the job seeker profile (jobseeker.profile, jobseeker.resume)

At the user's request, the My profile card with the section links is removed from the job seeker profile. In its place on the left are Active jobs and Completed jobs, with the same card design as Posted jobs on the employer profile. Below 1024 px they come after the profile details, as on the employer profile. The resume now opens from a View resume button beside Edit profile. The resume page also has no My profile card; it has a link back to the profile instead.

Changed `jobseeker/profile.blade.php`, `jobseeker/profile-jobs.blade.php` (new), `landing.css`, and `JobSeekerSetupTest`.

Verified: all 87 tests pass and the build includes the fonts. In headless Chrome at 320, 390, 768, 1023, 1024, and 1280 px, the profile and resume pages had no page-wide horizontal scroll. Not checked: a real phone, Firefox, and Safari.

Unfinished: both job lists show only the placeholder text "pleys huldir". Real jobs need the Job Applications and Job Orders modules, which are not built yet.

## 2027-01-01 - Application heading scrolls with the page under 1024 px (landing.css)

At the user's request, the heading of the application review page (Back, name, status, and date) is no longer fixed under 1024 px. The whole page scrolls instead of an inner box, so the extra scrollbar is gone and the cards use the full width. The top bar stays fixed. From 1024 px nothing changed: the heading stays, and the details scroll beside Review decision. Changed `landing.css`.

Verified: the build passes and includes the fonts. In headless Chrome at 320, 412, 768, 1023, 1024, and 1280 px, there was no page-wide horizontal scroll, the heading scrolled away only under 1024 px, and View documents stopped below the top bar. PHP tests were not run again because only CSS changed.

## 2027-01-01 - Review decision no longer floats on tablets (landing.css)

At the user's request, the Review decision card stays below the application details at every width under 1024 px. From 768 to 1023 px it used to stick to the bottom and cover up to 40% of the screen. From 1024 px it is still beside the details. Changed `landing.css`.

Verified: the build passes and includes the fonts. In headless Chrome at 320, 767, 768, 900, 1023, 1024, and 1280 px, the card did not cover the details and could be reached by scrolling. PHP tests were not run again because only CSS changed.

## 2027-01-01 - Application review heading (admin/application.blade.php)

At the user's request, the date submitted is on its own line below 768 px, so the text stays away from Back. View profile is removed from the page, because employers cannot open their profile until they are verified. Administrators can still open the profile page of an employer under review by its address; access rules are unchanged.

Changed `admin/application.blade.php`, `landing.css`, the profile rule in `system.md`, and `EmployerProfileTest`.

Verified: all 87 tests pass, run in groups, and the build includes the fonts. In headless Chrome at 320, 427, 767, 768, and 1280 px, the page had no page-wide horizontal scroll. Not checked: a real phone, Firefox, and Safari.

## 2027-01-01 - Lighter Account types and Review decision borders (landing.css)

At the user's request, the Account types panel and its small-screen dropdown have a very light gray border (`#e3e5e8`), instead of dark gray. The light blue of the account cards was tried first. The Review decision card on the application page has the same border. Changed `landing.css`.

Verified: the build passes and includes the fonts. Not checked in a browser.

## 2027-01-01 - Account types dropdown on small screens (admin/review-accounts.blade.php)

At the user's request, the Account types panel is a dropdown below 768 px, where it was full width and took about 200 px of height. It is now one 44 px row with the title, the total count, and an arrow. The three account types, each with its own count, open over the list. The total is red on Pending review and plain on Verified, like the counts in the panel. From 768 px, the panel is unchanged.

Changed `admin/review-accounts.blade.php`, `landing.css`, the filter panel rule in `DESIGN.md`, and `EmployerProfileTest`.

Verified: all 87 tests pass, run in groups, and the build includes the fonts. In headless Chrome at 320, 390, 767, 768, 1024, and 1280 px, both lists had no page-wide horizontal scroll. The dropdown opened by click, closed with Escape and a click outside, and changed the list. Not checked: a real phone, Firefox, and Safari.

## 2027-01-01 - Text-only active and hover states in the top bars (landing.css, nav-label)

At the user's request, desktop top bar links no longer have a pale rounded background or an underline. Hover is navy text; the current page is navy and bold. This applies to the admin, employer, job seeker, and landing top bars, and to the current page inside dropdowns, which keep the pale background on hover only. This replaces the dropdown highlight in the entry below. The `nav-label` class reserves the bold width so links do not shift. The hamburger menus keep their full-width highlight; the landing phone menu now uses bold navy instead of an underline.

Changed `landing.css`, `components/nav-group.blade.php`, `admin/dashboard.blade.php`, `jobseeker/layout.blade.php`, `landing.blade.php`, and a new top bar rule in `DESIGN.md`.

Verified: all 87 tests pass, run in groups, and the build includes the fonts. In headless Chrome at 1280 px, the four top bars had no background or underline, and the landing links did not move when the active link changed. No page-wide horizontal scroll at 320, 768, and 1024 px. Not checked: a real phone, Firefox, and Safari.

## 2027-01-01 - Employer accounts dropdown in the admin top bar (admin/dashboard.blade.php)

At the user's request, the admin top bar groups the two account lists in one dropdown, Employer accounts, with Pending review (formerly Review Accounts) and Verified (formerly Verified Accounts). Below 1024 px it is a tap-to-expand group in the hamburger menu. The page headings are Pending review and Verified accounts. URLs, permissions, and the review process are unchanged.

The dropdown is now a shared component, `x-nav-group`, also used by Job post in the employer menu. Both desktop dropdowns now highlight the current page.

Changed `components/nav-group.blade.php` (new), `admin/dashboard.blade.php`, `admin/review-accounts.blade.php`, `jobseeker/layout.blade.php`, `landing.css`, the terms in `system.md`, the menu rule in `DESIGN.md`, `AdminDashboardTest`, `OrganizationReviewTest`, and `EmployerProfileTest`.

Verified: all 87 tests pass, run in groups, and the build includes the fonts. In headless Chrome at 320, 390, 768, 1023, 1024, and 1280 px, the admin dashboard, both lists, an application, and an employer profile had no page-wide horizontal scroll. The admin and employer dropdowns worked by hover, click, Enter, Escape, and a click outside, and the phone groups expanded and collapsed. Not checked: a real phone, Firefox, and Safari.

## 2027-01-01 - Tap-to-expand groups in the hamburger menu (jobseeker/layout.blade.php)

At the user's request, Job post in the employer menu below 1024 px now expands and collapses, so the menu stays short when more menus are added. This replaces the always-open links in the entry below. The group starts open on job post pages and closed on other pages. The desktop dropdown is unchanged.

Changed `jobseeker/layout.blade.php`, `landing.css`, the menu rule in `DESIGN.md`, `ServiceRequestTest`, and `JobSeekerSetupTest`.

Verified: all 86 tests pass, run in groups. In headless Chrome at 320, 390, 768, 1023, 1024, and 1280 px, the employer home page, Drafts, and Find jobs had no page-wide horizontal scroll. The group worked by click and with Enter, opening a second sample group closed the first, and opening notifications closed the menu. Not checked: a real phone, Firefox, and Safari.

## 2027-01-01 - Hamburger menu for job seekers and employers (jobseeker/layout.blade.php)

At the user's request, the job seeker and employer top bar shows a hamburger menu below 1024 px, like the admin top bar. In the employer menu, the Job post links are always open under a small label. Applications, Job Orders, and Completed Projects stay grey because they are not built yet. From 1024 px, the links now stay in one row; they used to drop to a second row below 1216 px.

Changed `jobseeker/layout.blade.php`, `landing.css`, the phone and tablet menu rules in `DESIGN.md`, `ServiceRequestTest`, and `JobSeekerSetupTest`.

Verified: all 86 tests pass, run in groups. In headless Chrome at 320, 390, 641, 768, 1023, 1024, and 1280 px, Drafts, Find jobs, and the job seeker profile had no page-wide horizontal scroll. The menu closed with the button, Escape, a click outside, and opening the profile menu. Not checked: a real phone, Firefox, Safari, and opening notifications while the menu is open.

## 2027-01-01 - Local MariaDB login error 1130 (mysql.global_priv)

Every page failed with "Host 'localhost' is not allowed to connect". The local `mysql.global_priv` accounts table was corrupted: MariaDB had written its own startup messages into table files. Restored the three `global_priv` files from `C:\xampp\mysql\backup\mysql`. No application code or EKSPERTO data was changed.

Start MySQL with `C:\xampp\mysql_start.bat`. On copies of the data, starting `mysqld.exe` directly in a hidden window crashed it, and starting it from a batch file worked.

Verified: `root` connects, `users` has 39 rows, and the login page returns 200 on port 8000 and through Apache. Backup of the earlier state: `C:\xampp\mysql\data-backup-2027-01-01-before-global_priv-fix`.

Unfinished: `mysql.procs_priv` is still corrupted. The `procurement_app` MySQL account was lost. The XAMPP Control Panel start was not tested.

## 2026-12-30 - Latest post first in All jobs (jobseeker.jobs.index)

At the user's request, All jobs in Find jobs shows the most recently published job first; it was the soonest start date. Recommended, Bookmarked, and the industry filter keep their order. Setting a new date on an expired job does not change its publish date, so it does not move to the top.

Changed `JobListingController` and `JobListingTest`.

Verified: all 85 tests pass, including the new order. Not checked in a browser.

## 2026-12-30 - Smaller buttons on all screens, and a build fix (landing.css, vite.config.js)

At the user's request, buttons are smaller everywhere and stay this size on new screens: 36 px tall with 13 px labels, from `--button-height`. Full-width sign-in buttons are 40 px. Buttons keep an invisible 44 px tap area; the `tap-target` class adds it to buttons without a shared class.

Running `vite build` directly from a folder path with a lowercase `c:` left the fonts out and every page failed. `vite.config.js` now corrects the path. This was the cause of the failed build in the entry below.

Changed `landing.css`, `landing.blade.php`, `account.blade.php`, `jobseeker/profile.blade.php`, `vite.config.js`, and the button rules in `DESIGN.md`.

Verified: all 84 tests pass, and builds from `c:` and `C:` both include the fonts. In headless Chrome at 320, 768, and 1107 px, Posted jobs, the job form, the employer profile, Find jobs, the landing page, log in, and register had no page-wide horizontal scroll. Not checked in a browser: the admin review buttons, the resume buttons, account setup, Firefox, Safari, and a real phone.

## 2026-12-30 - Expired job message asks the employer (employer.requests.index, employers.jobs.show)

The message on an expired job is now red and asks if the employer is still looking for workers, with a "Set new date" link. All "Set new date" links on Posted jobs, the job page, and the employer's profile open the job form at the start date field.

Added `components/expired-job-note.blade.php`. Changed `employer/requests.blade.php`, `employer/job.blade.php`, `employer/profile-jobs.blade.php`, `employer/request-wizard-script.blade.php`, `landing.css`, and `ServiceRequestTest`.

Verified: all 84 tests pass and the build includes the fonts. In headless Chrome at 320, 768, and 1107 px, the red message fit on Posted jobs and the job page, and the form opened with the start date in focus. One earlier build of this change left out the fonts and every page failed; building again fixed it. Not checked: Firefox, Safari, and a real phone.

## 2026-12-30 - Posted jobs as cards with a three-dot menu (employer.requests.index)

Posted jobs uses the card design of Find jobs, without the employer's name and photo. Each card also shows the description, when it was posted, and Job details with the map. Edit (or Set new date), Post another job, and Close are in a three-dot menu at the upper right. At the user's request, View applicants stays visible, at the lower right. Drafts keeps its earlier list.

Changed `employer/requests.blade.php`, `ServiceRequestController`, `landing.css`, `ServiceRequestTest`, and `DESIGN.md`.

Verified: all 84 tests pass and the build includes the fonts. In headless Chrome at 320, 768, 1107, and 1400 px, the cards and the open menu fit with no page-wide horizontal scroll; Escape and a tap outside closed the menu, and Close opened the confirmation. Not checked: the map on this page in a browser, Firefox, Safari, and a real phone.

## 2026-12-30 - Old closed posts can get a new date (employer.requests)

The 2026-12-27 catalog migration closed old posts whose start had passed, and closed posts cannot be edited. A new migration, `2026_12_30_000002_reopen_posts_closed_by_the_catalog_migration.php`, opens those posts again, so they show as Expired with "Set new date". Posts that an employer closed stay closed. It has run on the local database and changed one post (id 1).

The employer must fill in the details that old posts never had, such as the experience needed and the duration, before saving. The address starts from the profile.

Changed `ServiceRequestTest` and `DATABASE.md`.

Verified: all 84 tests pass, including setting a new date on an old post. Not checked in a browser.

## 2026-12-30 - Expiry notifications and top bar search removed (employer.notifications.open, jobseeker.layout)

The header bell works for employers. Each expired job adds one notification, with a red dot while any is unread. Selecting one marks it as read and opens the job page, which now has "Set new date" for its employer. If a job gets a new date and expires again, a new notification is added. No email is sent.

Notifications are created when the employer opens a page, so no scheduled task is needed; an open page does not update by itself. They are in the new `notifications` table. The migration has run on the local database; other environments need `php artisan migrate`.

At the user's request, the search field, which did nothing yet, is gone from the top bar of job seekers and employers. The admin top bar had none. The bell of job seekers and administrators is still a preview, and the job seeker bell no longer shows a red dot.

Added `JobExpiryNotifications`, `EmployerNotificationController`, and `components/employer-notifications.blade.php`. Changed `ServiceRequest`, `routes/web.php`, `jobseeker/layout.blade.php`, `employer/job.blade.php`, `landing.css`, `ServiceRequestTest`, `DATABASE.md`, `DESIGN.md`, and section 9 of `system.md`.

Verified: all 83 tests pass and the build includes the fonts. In headless Chrome, the menu fit at 320, 768, 1107, and 1400 px, Escape closed it, and selecting the notification opened the job page with the red dot gone. Not checked: the job seeker top bar in a browser, Firefox, Safari, and a real phone.

## 2026-12-30 - Expired jobs and Set new date (employer.requests, employer.profile, employers.show)

An open job expires at its start time. Job seekers already could not find it in Find Jobs; now it is also hidden from the employer's profile, its job page, and its photo. Its employer and administrators still see it, marked Expired. "Set new date" opens the job form at Place and schedule with an empty start date. Saving a later date makes the same post public again, with no new post.

The plan for earlier applicants (ask about a new date, notify them of an updated post, Accept new date, Cancel application) is in section 13 of `system.md`, with the open decisions. None of it is built.

Changed `ServiceRequest`, `EmployerProfileController`, `employer/requests.blade.php`, `employer/request-form.blade.php`, `employer/request-wizard-script.blade.php`, `employer/profile-jobs.blade.php`, `employer/job.blade.php`, `landing.css`, `ServiceRequestTest`, and `system.md`.

Verified: all 82 tests pass and the build includes the fonts. In headless Chrome at 320, 768, and 1107 px, the Expired label and Set new date showed with no page-wide horizontal scroll, and saving a new date made the job Open again. Not checked: Firefox, Safari, and a real phone.

## 2026-12-30 - Exact pin on the map for job seekers (jobseeker.jobs.index, employers.jobs.show)

At the user's request, the map in Job details shows the employer's exact pin instead of a circle, and its caption is gone. This replaces the rounded position in the entries below, and also applies to jobs that already have a pin. Jobs without a pin still show the barangay outline, and the street stays hidden. The job form now tells employers that job seekers see the exact pin.

Changed `ServiceRequest`, `components/job-map.blade.php`, `employer/request-form.blade.php`, `resources/js/job-map.js`, `landing.css`, `JobListingTest`, `DATABASE.md`, and sections 9 and 10 of `system.md`.

Verified: all 81 tests pass and the build includes the fonts. In headless Chrome at 320, 768, and 1107 px, Find jobs showed the pin at its exact position with no page-wide horizontal scroll. Not checked: the full job page in a browser, Firefox, Safari, and a real phone.

## 2026-12-30 - Street optional when a job has a map pin (employer.requests)

The street and landmark are optional for an on-site job with a map pin, and the label says so. Without a pin they are still required to publish, and removing the pin makes them required again. This changes the entry below: after confirming a new location, the street is cleared but no longer has to be entered.

Changed `ServiceRequestRequest`, `employer/request-form.blade.php`, `employer/request-wizard-script.blade.php`, `resources/js/job-map.js`, `ServiceRequestTest`, and section 9 of `system.md`.

Verified: all 81 tests pass and the build includes the fonts. In headless Chrome, the field changed between required and optional when a pin was added and removed, and the dialog fit at 320, 768, and 1107 px. Not checked: Firefox, Safari, and a real phone.

## 2026-12-30 - Confirm the job address when the pin is elsewhere (employer.requests, employer.requests.pin-address)

The address of a new job still starts from the employer's profile. When the pin, from GPS or from the map, is in a different barangay, a dialog shows the pin's address. Confirming replaces the address in that job only, clears the street, and moves the cursor to it. Canceling keeps the earlier address and pin. A pin in the same barangay adds no dialog. This changes the entries below, where the pin never changed the address.

The server finds the barangay from the stored boundaries, so no location is sent to a geocoding service. It cannot find the street. `scripts/build-barangay-bounds.mjs` builds the new `resources/data/psgc/bounds.json`; run it again after rebuilding the boundaries. When the address cannot be found, the pin is still added and a message asks the employer to check the address.

Changed `PhilippineAddress`, `ServiceRequestController`, `routes/web.php`, `employer/request-form.blade.php`, `employer/request-wizard-script.blade.php`, `resources/js/job-map.js`, `ServiceRequestTest`, and section 9 of `system.md`.

Verified: all 80 tests pass and the build includes the fonts. In headless Chrome with a simulated GPS position, the same barangay, confirm, cancel, and selecting a point on the map worked. The dialog fit at 320, 768, and 1107 px. Not checked: Firefox, Safari, and real GPS on a phone.

Unfinished: during testing, `migrate --seed` ran on the local MySQL database by mistake, because the cached config in `bootstrap/cache/config.php` overrides environment variables. It added the "Test User" account (test@example.com) and rewrote the industry and task lists from the seeder. No jobs or other accounts changed.

## 2026-12-29 - Barangay boundary line instead of a circle on the map (employer.requests, jobseeker.jobs.index, employers.jobs.show)

Jobs without a pin now show the boundary line of their barangay. The earlier circle reached the barangay's farthest point, so it also covered neighboring barangays. Jobs with a pin still show a circle of the approximate area, because the exact spot is hidden from job seekers.

The boundaries are in `resources/data/psgc/boundaries`, one file for each city or municipality, about 32 MB in total. They replace the centers in the entry below. `scripts/build-barangay-boundaries.mjs` builds them from the detailed (hires) files of [philippines-json-maps v1.1.1](https://github.com/faeldon/philippines-json-maps/releases/tag/v1.1.1), and drops points that move a line by less than 8 m. The source boundaries are CC BY-IGO, so the map credits NAMRIA, PSA, and OCHA. The same 4 barangays still have no map without a pin.

Changed `PhilippineAddress`, `ServiceRequest`, `ServiceRequestController`, `routes/web.php`, `employer/request-form.blade.php`, `components/job-map.blade.php`, `resources/js/job-map.js`, `JobListingTest`, `ServiceRequestTest`, and `system.md`.

Verified: all 79 tests pass and the build includes the fonts. In headless Chrome, the line appeared in Find jobs at 320, 768, and 1107 px with no page-wide horizontal scroll. In the job form at 1107 px, it followed the chosen barangay, and adding and removing a pin worked. Not checked: Firefox, Safari, and a real phone.

## 2026-12-29 - Barangay map caption removed (jobseeker.jobs.index, employers.jobs.show)

At the user's request, the caption "The circle shows the barangay, not the exact address." is gone from the map of jobs without a pin. The caption for jobs with a pin is unchanged.

Changed `components/job-map.blade.php` and `JobListingTest`.

Verified: the job listing and employer profile tests pass. Not checked in a browser.

## 2026-12-29 - Barangay on the map for jobs without a pin (employer.requests, jobseeker.jobs.index, employers.jobs.show)

On-site jobs without a map pin now show their barangay as a circle on the map in Job details, including earlier posts with a barangay code. In the job form, the map appears when the barangay is chosen, and the employer can select the work location on it to add a pin without GPS. This changes the entry below, where jobs without a pin had no map. The street is never placed on the map automatically and stays hidden from job seekers.

The centers are stored in `resources/data/psgc/centers`, so no address is sent to a geocoding service. `scripts/build-barangay-centers.mjs` builds them from the [Philippine barangay shapes](https://github.com/faeldon/philippines-json-maps) (MIT, PSGC 3Q 2026). Of 42,010 barangays, 4 have no center, so jobs there have no map without a pin. Each circle is centered on the barangay's largest part and covers it; about 1 in 10 has a radius of 3.8 km or more.

Changed `PhilippineAddress`, `ServiceRequest`, `ServiceRequestController`, `ServiceRequestRequest` (pins are accepted from longitude 114, for Kalayaan, Palawan), `routes/web.php`, `employer/request-form.blade.php`, `employer/request-wizard-script.blade.php`, `components/job-map.blade.php`, `resources/js/job-map.js`, `JobListingTest`, `ServiceRequestTest`, and sections 9 and 10 of `system.md`.

Verified: all 79 tests pass and the build includes the fonts. In headless Chrome, choosing another barangay moved the circle, selecting a point on the map added a pin, and removing the pin brought the circle back. Find jobs and the job form had no page-wide horizontal scroll at 320, 768, and 1107 px. Not checked: Firefox, Safari, and a real phone.

## 2026-12-29 - GPS map pin on job posts and map in Job details (employer.requests, jobseeker.jobs.index, employers.jobs.show)

For on-site work, the employer can add an optional map pin with "Use my current location", then drag it, select another point, or remove it. The address is still required and GPS does not fill it in. The pin is kept in drafts, after a page reload, and in "Post another job". A pin outside the Philippines is refused, and online work has no pin.

Job seekers see a map inside Job details, on the job card and on the full job page. Selecting the location on the card opens Job details at the map; the location's icon and text look the same as before. Jobs without a pin have no map. Because the street address is hidden from job seekers, the map shows only a circle of the approximate area. The server rounds the pin, so its exact position is never sent to them.

The map uses the new `leaflet` package with OpenStreetMap tiles, which load only when a map is on screen. The new `latitude` and `longitude` columns are in `service_requests`. The migration has run on the local database; other environments need `php artisan migrate`.

Changed `ServiceRequest`, `ServiceRequestController`, `ServiceRequestRequest`, `employer/request-form.blade.php`, `employer/request-wizard-script.blade.php`, `employer/job.blade.php`, `jobseeker/jobs.blade.php`, the new `components/job-map.blade.php` and `resources/js/job-map.js`, `landing.css`, `vite.config.js`, `package.json`, `JobListingTest`, `ServiceRequestTest`, `DATABASE.md`, and sections 9 and 10 of `system.md`.

Verified: all tests pass and the build includes the fonts. In headless Chrome with a simulated GPS position, the pin could be added, moved, removed, auto-saved, and kept after a reload, and blocked or foreign locations showed a message. The Find jobs map was checked at 320, 375, 768, and 1107 px, the form at 320, 768, and 1107 px, and the full job page at 375 px, with no page-wide horizontal scroll. Not checked: Firefox, Safari, and real GPS on a phone.

Unfinished: browsers allow GPS only on HTTPS or localhost, so the live site needs HTTPS. The public OpenStreetMap tile server is for light use; a busy live site needs a map tile provider.

## 2026-12-29 - More visible verified badge in Find jobs (jobseeker.jobs.index)

The verified icon beside the employer's name is larger, has thicker lines, and uses a brighter green (`#2E7D32`), with no background. This green is not in the `DESIGN.md` palette, whose forest green looked almost black at this size.

Changed the `.job-verified` style in `landing.css`.

Verified: 76 tests pass and the build includes the fonts. In headless Chrome at 320, 375, 512, 768, and 1107 px, the badge stayed beside the name and there was no page-wide horizontal scroll. Not checked: Firefox, Safari, and a real device.

## 2026-12-29 - Employer name and photo above the job image in Find jobs (jobseeker.jobs.index)

Each job card starts with the employer: the logo for a company, institution, or business, or the photo for an individual employer, then the name and the verified badge. The photo and name open the employer's profile. An icon stands in when there is no logo or photo. The "Posted by" line is gone. On wide screens the bookmark button is on the same line; up to 512 px it stays at the right of the industry line.

Changed `jobseeker/jobs.blade.php`, `User`, `landing.css`, and `EmployerProfileTest`.

Verified: 76 tests pass and the build includes the fonts. In headless Chrome at 320, 375, 512, 768, and 1107 px, the employer line was above the image and there was no page-wide horizontal scroll. Not checked: Firefox, Safari, and a real device.

## 2026-12-29 - Verified badge beside the employer in Find jobs (jobseeker.jobs.index)

The employer's name on each job card has a green verified icon after it, with "Verified employer" for screen readers and on hover. Only verified employers have the badge, because the name itself is shown only for them.

Changed `jobseeker/jobs.blade.php`, `landing.css`, and `EmployerProfileTest`.

Verified: 75 tests pass and the build includes the fonts. In headless Chrome at 320, 375, 512, 768, and 1107 px, the badge stayed beside the name and there was no page-wide horizontal scroll. Not checked: Firefox, Safari, and a real device.

## 2026-12-29 - Job cards restored in Find jobs (jobseeker.jobs.index)

At the user's request, each job is a separate white card again, in one column with `--card-gap` between cards. This reverses the plain list in the entry below. The pay, bookmark button, posted time, description, and image size are unchanged.

Changed `jobseeker/jobs.blade.php` and the job styles in `landing.css`.

Verified: 75 tests pass and the build includes the fonts. In headless Chrome at 320, 375, 512, 768, and 1107 px, the bookmark button and posted time kept their places and there was no page-wide horizontal scroll. Not checked: Firefox, Safari, and a real device.

## 2026-12-29 - Job cards back to a plain list in Find jobs (jobseeker.jobs.index)

At the user's request, the jobs are again rows separated by lines, without the white card, border, and card gap. The pay below the tasks, the bookmark button, the posted time, the description, and the image size are unchanged.

Changed `jobseeker/jobs.blade.php` and the job styles in `landing.css`.

Verified: 75 tests pass and the build includes the fonts. In headless Chrome at 320, 375, 512, 768, and 1107 px, the bookmark button and posted time kept their places and there was no page-wide horizontal scroll. Not checked: Firefox, Safari, and a real device.

## 2026-12-29 - Posted time on job cards in Find jobs (jobseeker.jobs.index)

Each card shows how long ago the job was published, such as "Posted 2 hours ago" or "Posted 3 days ago". It is always at the lower right, on the same line as Job details, at every width. Pointing at it shows the exact Philippine date and time.

The new `service_requests.published_at` column is set when a job is first published, including from a draft. Editing the job does not change it. Earlier posts use their creation time because their publish time was not recorded. The migration has run on the local database; other environments need `php artisan migrate`.

Changed `ServiceRequest`, `ServiceRequestController`, `jobseeker/jobs.blade.php`, `landing.css`, `JobListingTest`, `ServiceRequestTest`, and `DATABASE.md`.

Verified: 75 tests pass and the build includes the fonts. In headless Chrome at 320, 375, 512, 768, and 1107 px, the posted time kept the same place in every card, with Job details open or closed, and did not overlap it. Not checked: Firefox, Safari, and a real device.

## 2026-12-29 - Job bookmarks in Find jobs (jobseeker.jobs.bookmark)

Each job card has an icon-only bookmark button at the upper right. Up to 512 px, where the image fills the card, the button is at the right of the industry line instead of on the image. It saves without reloading the page, and its icon gets a check when the job is bookmarked, with no background circle. An icon-only Bookmarked button beside All jobs lists the bookmarked jobs that are still open. A job stays in that list until the page reloads after its bookmark is removed, so the action can be undone.

Bookmarks are stored in the new `job_bookmarks` table. Only listed jobs can be bookmarked, and each account changes only its own bookmarks. The migration has run on the local database; other environments need `php artisan migrate`.

Changed `JobListingController`, `User`, `routes/web.php`, `jobseeker/jobs.blade.php`, `landing.css`, `JobListingTest`, `DATABASE.md`, and section 10 of `system.md`, which had excluded saving jobs.

Verified: 74 tests pass and the build includes the fonts. In headless Chrome at 320, 375, 560, 768, 1107, and 1280 px, the button did not cover text or the image and there was no page-wide horizontal scroll. The button's on and off states were checked with a simulated server response. Not checked: Firefox, Safari, and a real device.

## 2026-12-29 - Job cards with the pay below the tasks in Find jobs (jobseeker.jobs.index)

Each job is now a separate white card, in one column with `--card-gap` between cards. The pay is directly below the task names in every card and at every width, instead of the lower right. The image is 16rem wide, or 13rem at 768 px and below, so it matches the height of the text beside it. Up to 512 px, it is full width. The empty message is also a card.

Changed `jobseeker/jobs.blade.php` and the job styles in `landing.css`.

Verified: 73 tests pass and the build includes the fonts. In headless Chrome at 320, 375, 560, 768, 1107, and 1280 px, the pay was below the tasks in every card and there was no page-wide horizontal scroll. Not checked: Firefox, Safari, and a real device.

## 2026-12-29 - Progress bar removed from the job post form (employer.requests.create, edit, copy)

The row of five progress bars above the form is gone. Each step still shows its number and category name, such as "Step 1 of 5, The job". The account setup screens keep their progress bars.

Changed `employer/request-form.blade.php`, `employer/request-wizard-script.blade.php`, and `landing.css`.

Verified: 73 tests pass and the build includes the fonts. In headless Chrome at 320, 768, and 1107 px, the form had no script errors or page-wide horizontal scroll, and Next and Back moved between the first two steps. Not checked: the later steps, Firefox, Safari, and a real device.

## 2026-12-29 - Green Recommended button in Find jobs (jobseeker.jobs.index)

At the user's request, the Recommended button is green: light green when not selected, forest green with white text when selected. All jobs stays navy. This is an exception to the rule in `DESIGN.md` against green for ordinary buttons and selected options; that rule is unchanged.

Changed `jobseeker/jobs.blade.php` and the filter styles in `landing.css`.

Verified: 73 tests pass, the build includes the fonts, and both states were viewed in headless Chrome at 320 and 1107 px. Not checked: the hover color, Firefox, Safari, and a real device.

## 2026-12-29 - Job facts below a larger image in Find jobs (jobseeker.jobs.index)

The location, schedule, duration, and workers now start at the left edge below the job image and use the full row width. The full description is always visible below them and is no longer repeated in Job details, which follows. The pay has one fixed place in every job: the lower right, on the same line as Job details. Up to 512 px, it has its own line at the left, above Job details, so long amounts fit. The image is wider: 14rem instead of 11rem, and 11rem instead of 9rem at 768 px and below. Up to 512 px, the image stays full width and the row stays stacked.

Changed `jobseeker/jobs.blade.php` and the job row styles in `landing.css`. `JobListingTest` now checks that the description is visible and escaped. The employer's own job list is unchanged.

Verified: 73 tests pass and the build includes the fonts. In headless Chrome, the page had no page-wide horizontal scroll at 320, 375, 560, 768, 1107, and 1280 px. The pay kept the same place in every job and did not overlap Job details, closed or open. Not checked: Firefox, Safari, and a real device.

## 2026-12-29 - Hamburger menu in the admin top bar (admin.dashboard and other admin pages)

Below 1024 px, the admin top bar is one row: a hamburger button and EKSPERTO on the left, notifications and the profile on the right. The button opens Dashboard, Review Accounts, and Verified Accounts in a menu under the bar. The menu closes with the button, Escape, or a tap outside. Wider screens keep the links in the bar. Below 400 px, the profile shows only the avatar, because the name does not fit.

Changed `admin/dashboard.blade.php`, the top bar styles in `landing.css`, and `AdminDashboardTest`. `DESIGN.md` now records the approved rules for menus, tables, and cards for later screens. The Account types filter now sticks at the same height on every width, because the bar no longer has a second row.

Verified: 73 tests pass and the build has its 12 font files. In headless Chrome at nine widths from 320 to 1280 px, the menu opened and closed in each way, the bar stayed one row, the name was not cut off, and there was no horizontal scroll. Not checked: Firefox, Safari, and a real device. The Job Seeker and Employer top bars are unchanged.

## 2026-12-29 - Account list cards up to 1152 px (admin.dashboard, admin.accounts.verified)

The account lists now show cards below 1152 px instead of 768 px, because the table does not fit beside the Account types panel on smaller screens. The cards and the Account types filter always stay in one column. The list heading and account type line up with the card contents instead of touching the card edges. In the table, the account type in the heading row, such as "Personal employers", has a wider cell and no longer crosses the table edge.

Changed `admin/review-accounts.blade.php`, the review styles in `landing.css`, and the table rule in `DESIGN.md`.

Verified: 73 tests pass and the build has its 12 font files. In headless Chrome, the personal, company, empty, and verified lists had no overflowing text and no horizontal scroll at 320, 640, 768, 900, 1024, 1151, 1152, and 1280 px. Not checked: Firefox, Safari, and a real device.

Unfinished: the build leaves out the fonts when the terminal's folder path starts with a lowercase `c:`, and pages then return a 500 error. Build from a path that starts with `C:`. This is the cause of the build problem in the entry below; `npx vite build` alone does not fix it.

## 2026-12-29 - Account lists as cards on phones (admin.dashboard, admin.accounts.verified)

Below 768 px, each row in Review Accounts and Verified Accounts is now a separate card with `--card-gap` between cards. A card shows the account name, account type (with any resubmitted or name change note), submission date, and a Review or View profile button at the lower right. The representative or business name and the industry are hidden there. The page scrolls as a whole instead of inside the table. Wider screens keep the table.

Changed `admin/review-accounts.blade.php`, the review styles in `landing.css`, and the table rule in `DESIGN.md`.

Verified: 73 tests pass and the build has its 12 font files. In headless Chrome, the pending, empty, and verified lists had no page-wide horizontal scroll at 320, 375, 768, and 1280 px. Not checked: Firefox, Safari, and a real phone.

Unfinished: one `npm run build` left the fonts out of the manifest, which made pages return a 500 error. Running `npx vite build` fixed it. The cause is not known.

## 2026-12-28 - Posted jobs newest first (employer.profile, employers.show)

Posted jobs on the employer profile now run from newest to oldest, still 10 per page. The order uses the date each job was first saved, because the publishing date is not stored.

Changed `EmployerProfileController`, `EmployerProfileTest`, and the rule in `system.md` section 10.

Verified: 73 tests pass, including the new order for the owner, administrators, and job seekers. No styles changed, so no build or browser check was made.

## 2026-12-28 - Posted jobs as separate cards (employer.profile, employers.show)

In the Posted jobs column, the heading and each job are now separate cards with `--card-gap` between them, matching the profile cards. The "No posted jobs yet" message is a card too.

Changed the `.employer-jobs` styles in `landing.css`.

Verified: 73 tests pass and the production build passed with its 12 font files. In headless Chrome, the company and personal owner pages had equal gaps between all cards (8 px at 320 and 768 px, 12 px at 1280 px) and no page-wide horizontal scroll.

## 2026-12-28 - Employer profile split into cards (employer.profile, employers.show)

The single profile card is now three cards: the overview with photos and names, the details, and Verification. They use the same `--card-gap` as the Job Seeker profile and the Posted jobs card. The details card has a new heading, such as "Company details".

Changed `employer/profile.blade.php` and removed the unused `.employer-verification` rule from `landing.css`.

Verified: 73 tests pass and the production build passed with its 12 font files. In headless Chrome, the company and personal owner pages had equal gaps between all cards (8 px at 320 and 768 px, 12 px at 1280 px) and no page-wide horizontal scroll.

## 2026-12-28 - Verified Accounts page and View profile (admin.accounts.verified, admin.applications.show, employers.show)

Review Accounts lists pending applications only again. Verified accounts have their own page, Verified Accounts (`GET /admin/verified-accounts`), with a link in the admin top bar. It lists each account's details by type, with a View profile link that opens in a new tab. The top bar links move to their own row below 1024 px.

The application review page keeps the submitted details as its first view and has a View profile link that opens the employer's profile in a new tab.

- Administrators can now also open the profile of an employer whose application is under review. Job seekers still see verified employers only.
- A profile under review shows "Under review" in its Verification section.
- Changed `OrganizationReviewController`, `EmployerProfileController`, `User::scopeEmployersWithStatus()`, `admin/application.blade.php`, `admin/review-accounts.blade.php`, and `employer/profile.blade.php`. `system.md` section 10 records the rule.

Verified: 73 tests pass and the production build passed with its 12 font files. In headless Chrome, the queue, verified accounts, review, and profile pages had no page-wide horizontal scroll at 320, 768, and 1280 px.

## 2026-12-28 - No badge under Verification (employer.profile, employers.show)

Removed the repeated verified badge under the Verification heading in `employer/profile.blade.php`. The badge beside the employer's name and the status of each document stay. Personal employers without a business now see their Employer identity status there, so the section is not empty.

Verified: 73 tests pass. No styles changed, so no build or browser check was made.

## 2026-12-28 - Employer profile open to administrators and job seekers (employer.profile, employers.show, employers.jobs.show)

All employer types now have one profile page with their verification and posted jobs, which administrators and job seekers can view.

- `employer/profile.blade.php`: the left menu is gone and Verification sits below the details. The new Posted jobs card (`employer/profile-jobs.blade.php`) is on the right, 40% as wide as the profile card from 1024 px, and below it on smaller screens. Jobs run from oldest to newest, 10 per page, including closed jobs but not drafts.
- `employers.show` (`GET /employers/{id}`): the view-only profile of a verified employer. Guests must log in, and other employers are refused. Visitors do not see the street address or the editing controls.
- `employers.jobs.show` (`GET /employers/{id}/jobs/{job}`, `employer/job.blade.php`): the full job page opened by View. It has no Apply button yet.
- Find Jobs links each verified employer's name to its profile. Review Accounts has a new verified employers list for administrators.
- `EmployerProfileController`, `User`, `ServiceRequest`, and the `view-employer-pages` gate hold the access rules. `system.md` section 10 records them.

A profile is not available to visitors while the employer's name change is under review. Jobs are ordered by the date they were first saved, because the publishing date is not stored.

Build note: `npm run build` from Git Bash left out the fonts again and pages returned errors until it was rebuilt from PowerShell at `C:\xampp\htdocs\ekspertoApp`.

Verified: 73 tests pass and the production build passed with its 12 font files. In headless Chrome with a temporary database, the owner, job seeker, and administrator pages had no page-wide horizontal scroll at 320, 768, and 1280 px.

## 2026-12-28 - Verified employers go to the dashboard (employer.dashboard, company.pending)

Once an administrator verifies an account, the applicant goes to the employer dashboard.

- `User::homeRoute()`: verified companies and institutions now use `employer.dashboard` after login, instead of My account.
- `RequireAccountSetup`: opening or refreshing the waiting page after verification redirects to the dashboard. Before, it returned a 403 error.
- `employer/application.blade.php`: an open waiting page checks every 30 seconds, and when the tab is opened again, then moves to the dashboard.
- Personal accounts in Job Seeker mode are unchanged: they stay in that mode until they choose Switch to employer.

Verified: 69 tests pass. In headless Chrome, an open company waiting page moved to the dashboard by itself after verification, and the dashboard had no page-wide horizontal scroll at 320, 768, and 1280 px. The dashboard main area is still empty because its content is not finalized.

## 2026-12-28 - Recheck only the affected documents (application.resubmit)

After a resubmission, administrators check again only the documents compared with a detail that changed. Before, any name change sent back every document, and an address change sent back none.

- Representative or applicant name: the authorization or ID photo.
- Company or business name: the business documents and the authorization.
- Company or business address: the business documents.
- New file or phone number only: other verified documents stay verified.
- `EmployerApplication::needsRecheck()` uses the mismatch reasons each document already has, so the two lists stay the same. `system.md` section 6 records the rule.

Applications already waiting for review keep the marks they had when they were resubmitted.

Verified: 68 tests pass. No screens changed, so no browser check was made.

## 2026-12-28 - No resubmission without changes (application.resubmit)

Applicants can no longer resubmit a returned application that has no changes.

- `EmployerApplicationController`: the server compares the application before and after, and refuses the request if nothing changed.
- `employer/application.blade.php`: Resubmit application is disabled, with a short note, until a field differs from its saved value or a file is chosen. Undoing the change disables it again.
- `address-script` component: marks when address choices are loading, so the button stays disabled until they finish.
- `system.md` section 6 records the rule.

Verified: 66 tests pass and the production build passed. In headless Chrome at 320, 768, and 1280 px, the button turned on after a change and off again after undoing it, with no page-wide horizontal scroll.

## 2026-12-28 - Sticky Progress card on the applicant page (company.pending)

From 1024 px, the Progress card stays in view while the applicant scrolls the application. A long history scrolls inside the card. On smaller screens it stays at the top of the page and does not follow, because it would cover the form.

- `landing.css` (`.application-progress`) and `employer/application.blade.php` (keyboard focus for scrolling a long history).

Verified: 66 tests pass and the production build passed. In headless Chrome, the card stayed in view at 1024 and 1280 px and scrolled normally at 320 and 768 px, with no page-wide horizontal scroll.

## 2026-12-28 - Applicant view matches the account review (company.pending, application.document)

Applicants now see their application in the same cards and order as administrators, and can view every document they submitted, including verified ones.

- `EmployerApplication::cards()`: sets the cards and their order for both the applicant and the admin pages.
- `application.document` (`GET /application/documents/{document}`): shows applicants only their own documents. Admin and applicant pages share the same file checks and the `document-preview` component.
- `employer/application.blade.php`, with new `application-fields` and `application-status` views: a returned part is edited inside its card. Cards use `--card-gap`.
- Name or address mismatch: the page now says to correct the detail or upload a new document, not both. The rule itself did not change.
- `system.md` section 6 records that applicants see their documents.

Verified: 66 tests pass and the production build passed. In headless Chrome at 320, 768, and 1280 px, a returned company application had no page-wide horizontal scroll, its documents loaded, and it was resubmitted by changing only the representative's name. Institution, personal, and admin pages were checked at 1280 px.

## 2026-12-28 - Verify button for each document (admin.applications.show)

In account review, each document now has a green Verify button instead of the Okay option. Once selected, it shows a green check and "Verified". The administrator can still switch between Verified and Needs changes until they submit a decision.

- `admin/part-check.blade.php`, `landing.css`: the button is still a radio option, so the keyboard and the saved values work as before.
- `system.md` section 6 and the messages now say "verified" instead of "okay".

Verified: 65 tests pass and the production build passed. In headless Chrome at 320, 768, and 1280 px, switching a document from Verified to Needs changes and back worked, with no page-wide horizontal scroll.

## 2026-12-28 - View documents link (admin.applications.show)

The company details card on the account review page now ends with a light blue "View documents" link that scrolls to the documents.

- `admin/application.blade.php`: the link goes to the Company documents card. Accounts without that card go to the card with the authorization document or ID photo.
- `landing.css`: smooth scrolling, unless the device asks for reduced motion. The blue is light but still readable on white.

Verified: 65 tests pass and the production build passed. In headless Chrome at 320, 768, and 1280 px, clicking the link showed the documents card, with no page-wide horizontal scroll. Institution and personal accounts were also checked at 1280 px.

## 2026-12-28 - Shared card gap (--card-gap, admin.applications.show)

The cards on the account review page now have the same gap as the cards on the Job Seeker profile: 8 px on phones, up to 12 px on wide screens.

- `landing.css`: new `--card-gap`, used by the profile pages and the account review page. The profile gap itself did not change.
- `DESIGN.md` section 5: new screens must use `--card-gap` between cards. This replaces the old 16 px card stack rule.

Not changed: the Review Accounts list and the applicant's application page keep their current gaps.

Verified: 65 tests pass and the production build passed. In headless Chrome at 320, 768, and 1280 px, the review page gaps matched the shared value, with no page-wide horizontal scroll.

## 2026-12-28 - Document-only checks and selected reasons in account review (admin.applications.show, admin.applications.decide)

Administrators now mark only the documents as okay or needs changes. They select reasons from a list and no longer type notes.

- Layout (`admin/application.blade.php`, new `part-details` and `part-document` views): the address is in the company details card. The representative's details and authorization document share the next card. The company documents follow in one card with no lines between them. Personal employers get the same order with their own details and ID photo.
- Reasons (`EmployerApplication::reasonOptions()`): each document has its own checkbox list, plus Others with a typed reason. At least one is required for Needs changes.
- Decision card: lists the selected reasons below Return for changes. Rejecting an application uses them, so there is no reason box. Rejecting a name change still needs a typed reason, because that review has no document checks.
- Name or address mismatch: the applicant can correct that detail, upload a new document, or both (`EmployerApplicationController`). Resubmitting without either is refused.
- `landing.css`: removed an extra page scroll bar on the review page.
- `system.md` section 6 records the changed rules. No migration is needed. Earlier notes are still shown.

Limit: a detail opens for the applicant only through a mismatch reason. A wrong phone number, industry, or website cannot be opened by itself, and Others opens only the document.

Verified: 65 tests pass and the production build passed. In headless Chrome with a temporary database, the company review at 320, 768, and 1280 px, the personal review at 1280 px, and the returned application page at 320 and 1280 px had no page-wide horizontal scroll. The reason list and Return for changes worked. Not checked: Firefox and Safari.

## 2026-12-28 - Employer application checklist, resubmission, and tracking (admin.applications.decide, application.resubmit, company.pending)

Administrators now check each part of an employer application. Applicants can track the application and correct only the parts that need changes.

- Admin review: each part is marked Okay or Needs changes with a note. The decisions are Verify account, Return for changes, and Reject application. Rejection is final and is for fake documents. A decision from an outdated page is refused.
- Applicant page (`employer/application.blade.php`, `EmployerApplicationController`): replaces the page that only had Log out. It shows the status, the dated steps, and each part. A returned application is edited and resubmitted there; verified parts are locked on the server too. Job seekers applying as employers see it at `employer.setup`.
- `EmployerApplication`: lists the parts of an application and records each step. If a name changes, the documents must be checked again.
- New column `users.application_review` (`2026_12_28_000001_add_application_review_to_users.php`), encrypted. Run `php artisan migrate` on other computers.
- On phones, the decision card now comes after the details so it does not cover the checklist.
- Shared parts: `setup-shell`, `address-script`, and `application-timeline` components. The old `auth/organization-pending` view was removed.
- `system.md` section 6 records the approved rules.

Applications that were already rejected stay rejected and cannot be resubmitted.

Verified: 63 tests pass, including the new `EmployerApplicationTest`, and the production build passed. In headless Chrome at 320, 768, and 1280 px, the applicant and admin screens had no page-wide horizontal scroll, and the checklist buttons and address dropdowns worked. Not checked: Firefox and Safari.

Not done: email or in-app notifications when an application is returned or decided. Job seekers applying as employers can still change the phone number and address in their Job Seeker profile, which their application shares.

## 2026-12-28 - Scroll bar beside the account details (admin.applications.show)

On wide screens, the scroll bar on the account review page was at the right of the Review decision card, even though only the account details scroll. It is now on the account details card.

- `landing.css`: from 1024 px, `.review-record` scrolls by itself and `.review-decision` stays in place beside it. Below 1024 px, the decision card still stays at the bottom.
- `admin/application.blade.php`: keyboard focus and the region label moved to the account details card, so the arrow keys scroll it.

Verified: 58 tests pass and the production build passed. In headless Chrome at 320, 768, 1024, and 1280 px, and in a short 1280 × 450 px window, the last document and the open rejection form can be reached, with no page-wide horizontal scroll. Not checked: Firefox and Safari.

## 2026-12-28 - Icons no longer push text on reload (icons.css, font-preload, subset-icons.mjs)

On every reload, each icon took the width of its full name until the 4 MB icon font loaded, then the text beside it jumped back. Icons now keep their final size from the start.

- `resources/css/icons.css`: replaces the package's icon stylesheet. Icons have a fixed width of one character, and a fallback font with the same line metrics keeps the baseline in place.
- `scripts/subset-icons.mjs`: builds an icon font with only the icons named in the views, scripts, PHP, and database files (338 icons, 62 KB). It runs before `npm run build` and `npm run dev`, and stops the build if a kept icon does not work. The output in `resources/fonts` is not committed.
- `components/font-preload.blade.php`: loads the icon font and the two main text fonts early, on all layouts that use `landing.css`.
- New development packages: `subset-font` and `fontkit`.

When adding an icon that is not used anywhere yet, run `npm run build` again, or `npm run icons` while the dev server is running. The font supports only the regular, unfilled style.

Verified: 58 tests pass and the production build passed. In headless Chrome, 17 pages at 320, 768, and 1280 px were compared with the icon font delayed by 1.5 seconds: before, up to 510 elements moved on a page; now none move. The final layout matches the old one, with no page-wide horizontal scroll. Not checked in a browser: the admin and pending verification screens, Firefox, and Safari.

## 2026-12-28 - Green usage rule (DESIGN.md, landing.css, verify and success elements)

Green is now used only for success feedback, verified badges, verify buttons, security icons, and positive-status chips, at about 8–10% of the interface color. Images and SVG files are not counted and were not changed. The green color values are the same as before.

- `DESIGN.md`: new "Green usage" section with the color for each use.
- Now green: the Verify Account button (`auth/verify`), the admin Verify account and Approve name change button, "Verified" badges (`.employer-badge`, now a filled pill, also for each verified document), the check on success messages, the approved employer application icon, and lock and shield icons on the login, verify, password update, and landing screens.
- No longer green: list bullets and the agriculture and work icons on the landing page, and the icon of a selected setup option.
- `components/flash-status.blade.php`: success messages show a green check. Messages flashed with `status_info` do not: application rejected, closed jobs can't be edited, and the password reset request.

Verified: 58 tests pass and the production build passed with its 12 font files. In headless Chrome with a temporary database, the login, landing, verify, company verification, and admin review screens had no page-wide horizontal scroll at 320, 768, and 1280 px. The green share was judged by eye, not measured. Not checked in a browser: the approved employer application screen, the password update dialog, and the success page.

## 2026-12-27 - Find Jobs for job seekers (jobseeker.jobs.index, jobseeker.jobs.image)

Job seekers can now view posted jobs on one page. The Find Jobs link in the header opens it. The public landing page and the job seeker dashboard are unchanged.

- `JobListingController`: opens on Recommended, with "All jobs" and a filter for any active industry (`?industry=all` or an industry code), 12 jobs per page. Recommended uses the saved preferences: jobs in the preferred industry, with preferred tasks first, then the nearest when "Nearby" is preferred, then the earliest start.
- `ServiceRequest::scopeAvailableTo()`: only open jobs that have not started (Philippine time) and were posted by another account. The page and the photo route both use it.
- `access-job-listings` in `AppServiceProvider`: only accounts in Job Seeker mode can open the page and photos.
- `resources/views/jobseeker/jobs.blade.php` and `landing.css`: job rows with a "Job details" section. The street is never shown, and old posts with typed location text show "On-site" only.
- `system.md`: new section 10 records the rules; later sections were renumbered.

Verified: 58 tests pass, including the new `JobListingTest`. The production build passed with its 12 font files. In headless Chrome with a temporary database, the recommended list, all jobs, paging, and the industry filter worked, with no page-wide horizontal scroll at 320, 768, and 1280 px. Not checked: Firefox and Safari.

Not done: applying, keyword search (the header search is still a preview), and showing the employer's name on a job.

## 2026-12-27 - Auto save for job post drafts (employer.requests.create, .copy, .edit, .store, .update)

New job posts and drafts now save themselves as a draft. The "Save as draft" button stays, for saving and leaving right away. Published posts are never saved automatically.

- `request-wizard-script.blade.php`: saving starts once the title is valid and the employer has changed something. Values filled in from the profile alone do not create a draft. It saves 2 seconds after the last change, and the first draft is made as soon as the title field is left. A status line under the buttons shows "Saving…", "Draft saved.", or why it was not saved. Failed requests are tried again after 10 seconds.
- One draft per post: after the first save, the page address and form switch to that draft, so a reload, "Save as draft", or Publish updates it. A submit waits for a save that is still running. Leaving the page sends the last text changes to a draft that already exists.
- Unfinished values (for example a start date without a time) are left out so the rest can still be saved.
- A chosen photo is uploaded with the auto save and then shows as "Current photo". Removing a saved photo still happens only on "Save as draft" or Publish.
- `ServiceRequestController::save()` returns JSON with the draft's URLs when a draft request asks for JSON. Validation, ownership, and the published-post check (403) are the same as before.
- `request-form.blade.php` and `landing.css`: status line; the `remove_image` field is now on every new post and draft. `system.md` section 9 records the rule.

Verified: 55 tests pass, including the new `test_auto_save_updates_one_draft_and_never_a_published_post`. The production build passed with its 12 font files. The real pages were run in headless Chrome against a temporary database: no draft without a title, one draft after the title, an unfinished date left out, photo upload, reload and leaving with unsaved typing, and "Save as draft" during a running auto save (no duplicate). No page-wide horizontal scroll at 320, 768, and 1280 px. Not checked: Firefox, Safari, and a lost connection. Leaving within a moment of typing the first title, before the first save, can still lose that title.

## 2026-12-27 - Job post form keeps its fields on page reload (employer.requests.create, .edit, .copy)

Reloading the job post form no longer erases what was typed. All fields, chosen tasks, skills, address, the chosen photo, and the current step come back.

- `request-wizard-script.blade.php`: unsaved input is kept in `sessionStorage` when the page unloads, per tab, account, and page address. It is restored only on a reload. Opening the form normally starts from the server's values and clears what was kept. Submitting (publish, save, or draft) also clears it.
- The photo is kept in the browser's IndexedDB (`job-form-photos`) because it is too large for `sessionStorage`. It is deleted on submit, on Remove, or at the next normal visit in the same tab. Any left behind are deleted when the form is opened a day or more later.
- `request-form.blade.php`: the form has `data-user`, so kept input is never restored for another account.
- Nothing is saved on the server; Save as draft is still the way to continue later or on another device.

Verified: 54 tests pass. A headless Chrome script filled in the form and reloaded it twice: title, industry, tasks, other task, description, skills, experience, address, schedule, pay, meals, photo, and step were all restored. It also confirmed that a removed photo stays removed, a normal visit starts fresh, and submitting clears the kept input. Not checked: Firefox and Safari. After a submit that fails the server's checks, the photo must still be chosen again, as before.

## 2026-12-27 - Visual photo upload on the job post form (employer.requests.create, .edit)

The Details step's plain file field is now an upload box with a photo icon, a "Choose photo" button with an upload icon, and drag and drop. The photo stays optional, and the server rules did not change.

- `request-form.blade.php`: the real file input covers the whole box, so clicking, dropping, and the keyboard all work on it. "or drag it here" shows only on devices with a mouse.
- `request-wizard-script.blade.php` (`syncPhoto()`): shows a preview and the file name after choosing, and "Replace photo" and "Remove photo". A wrong file type or a file over 5 MB shows an error under the box. On a post with a saved photo, Remove marks it for removal on save (`remove_image`) and can be undone with "Keep current photo".
- `resources/css/landing.css`: `.request-upload*` styles replace `.request-file` and `.request-preview`.
- Build note: run `npm run build` from `C:\...` with an uppercase drive letter. A build from Git Bash left the font files out, so icons showed as words. Rebuilding from PowerShell at `C:\xampp\htdocs\ekspertoApp` fixed it.

Verified: 54 tests pass; `ServiceRequestTest` now also checks the upload box for new posts and posts with a photo. The production build passed with its 12 font files. In headless Chrome, the empty, chosen, wrong-type, saved-photo, and removed states were rendered at 320 px, the empty state at 768 px, and the chosen state at 1280 px, with no page-wide horizontal scroll. The 5 MB error was checked by script. Not checked: dragging a real file with a mouse.

## 2026-12-27 - Account industry as the default on new job posts (employer.requests.create, .copy)

A new job post now starts with the industry on the employer's account (chosen in account setup or later changed in the profile), and that industry's tasks are shown right away. The employer can still choose any other industry, for example a retail company posting a job for a plumber. The account's industry does not change.

- `ServiceRequestController::profileIndustryId()` finds the active industry for the account's code. "Post a job" and "Post another job" use it. Accounts with no industry, or an old code that is no longer in the list, still start with "Choose an industry". Editing a post or draft keeps its own saved industry.
- `request-form.blade.php` shows a hint under Industry when it was filled in: "Filled in from your profile. You can choose a different industry for this job."
- `system.md` section 9 records the rule.

Verified: 54 tests pass, including the new `test_new_posts_default_to_the_account_industry_but_allow_another`. The first step of the form was rendered for a retail account at 320, 768, and 1280 px, with no page-wide horizontal scroll. No CSS changed.

## 2026-12-27 - Job post drafts and the "Job post" navigation (employer.requests.drafts, .destroy)

The employer navigation item "Request service" is now "Job post". Its options are Post a job, Posted jobs, and Drafts (`resources/views/jobseeker/layout.blade.php`). The list page and the back links now say "Posted jobs".

- Status `draft` was added to `RequestStatus`. `2026_12_27_000004_allow_draft_service_requests.php` makes `scheduled_at` and `price` nullable. It was applied to the local `ekspertoApp` database after a backup at `C:\xampp\backups\ekspertoApp-2026-12-27-before-drafts.sql`; both existing posts are unchanged.
- The form has a "Save as draft" button on every step, for new posts and drafts only (`request-form.blade.php`, `request-wizard-script.blade.php`). It skips the step checks (`formnovalidate`) and asks only for a title. In the markup it sits after Publish, so pressing Enter still moves to the next step. CSS order shows it beside Back.
- `ServiceRequestRequest`: when `action=draft`, only the title is required. Any other value given must still be valid (for example the address chain, price format, and a start date and time given together). The future-start and pay-unit checks run only on publish. `jobData()` stores empty values as null.
- `ServiceRequestController`: a draft saves with status draft and redirects to Drafts ("Draft saved."). Publishing a draft runs every check, opens it, and shows the same "is published" line as a new post. Sending `action=draft` for a published post returns 403. Posted jobs hides drafts. Close and Applicants return 404 for drafts.
- New Drafts page `GET /employer/requests/drafts` (`resources/views/employer/drafts.blade.php`) lists the owner's drafts, newest saved first. Each row shows its image, industry (or "No industry yet"), title, tasks, last saved time, and start, with Continue editing and Delete. `DELETE /employer/requests/drafts/{id}` asks for confirmation, deletes only the owner's own drafts (404 otherwise, including published posts), and removes the draft's photo.
- The confirmation dialog is now the shared `resources/views/employer/confirm-dialog.blade.php`, used by Close and Delete draft.
- `system.md` section 9 and `DATABASE.md` describe drafts.

Verified: 53 tests pass. The new `test_drafts_save_incomplete_posts_and_publish_with_full_checks` covers title-only saving, invalid values refused in a draft, ignored `user_id` and `status`, drafts hidden from Posted jobs, publishing an incomplete draft refused, publishing a complete one, a published post refused as a draft, and delete ownership and photo removal. The production build passed. The Drafts page and the form buttons were rendered at 320, 768, and 1280 px with no page-wide horizontal scroll. At 320 px, Next wraps to its own line below Back and Save as draft.

## 2026-12-27 - Default image preview removed from the job post form (employer.requests.create, .edit)

At the user's request, the job post form no longer mentions the default industry image. The Details step's photo field is again a plain optional upload. The preview and its caption ("Without a photo, your job post shows this image for its industry."), the `data-cover` attributes on industry options, the preview script, and the `.request-cover` styles were removed. Review shows "None" again when no photo is chosen. The industry image is still used where posts are shown, as the Posted requests list does. Files: `request-form.blade.php`, `request-wizard-script.blade.php`, `resources/css/landing.css`, `tests/Feature/ServiceRequestTest.php` (now checks that the form has no industry image).

Verified: 52 tests pass and the production build passed.

## 2026-12-27 - Job images on the Posted requests list (employer.requests.index)

Each row in `resources/views/employer/requests.blade.php` now starts with the post's image from `ServiceRequest::coverImageUrl()`: the uploaded photo, or the industry image when there is none. The image is 16:9 and lazy-loaded. Its alt text is "Job photo" for an uploaded photo and empty for an industry image, because the industry name is already in the row. A closed post's image is greyed out. Layout (`.request-row`, `.request-row-image` in `resources/css/landing.css`): an 11rem image column on desktop, 9rem on tablet with the actions on their own line, and a full-width image above the details at 32rem and below.

Verified: 52 tests pass. The publish test now checks that the list shows the uploaded photo and not the industry image, and the industry image test checks that the list shows `repair.svg` for a post without a photo. The production build passed. The rendered list, with open and closed sample posts, was checked at 320, 768, and 1280 px, with no page-wide horizontal scroll.

## 2026-12-27 - Default industry images for job posts without a photo (public/images/industries, Industries::cover)

The photo on a job post stays optional. A post without a photo now has a default cover image for its industry, so a future job card is never blank.

- 24 SVG covers in `public/images/industries/{code}.svg`, one per industry including Others, each with its own scene (for example a nipa hut and rice field, a tower crane, a delivery truck, a blueprint, a stage). All share the EKSPERTO hero look: navy and teal sky, dot grid, telemetry line, faint skyline, and green ridges. Each file is 2.4 to 5.2 KB (120 KB for all 24) and is used in place of heavy photos. They come from `scripts/generate-industry-covers.js` (`node scripts/generate-industry-covers.js public/images/industries`).
- `Industries::cover($code)` returns the image URL, with an unknown or empty code falling back to `other.svg`. `ServiceRequest::coverImageUrl()` returns the uploaded photo when there is one, otherwise the cover for the post's industry. Old posts use their legacy `industry` code.
- Job post form, Details step (`request-form.blade.php`, `request-wizard-script.blade.php`): under the photo field, a preview shows the cover for the chosen industry, captioned "Without a photo, your job post shows this image for its industry." It changes with the industry and hides while a new photo is chosen or a current photo is kept. Review shows "None (industry image is shown)". Styles: `.request-cover` in `resources/css/landing.css`.

Verified: 52 tests pass, including the new `test_posts_without_a_photo_use_their_industry_cover` (a file exists for every seeded industry, the fallback to Others, the uploaded photo winning, legacy posts). The production build passed. All 24 covers were rendered in Chrome and checked. The rendered Details step was checked at 320, 768, and 1280 px: the image scales to the column, with no page-wide horizontal scroll, and choosing Repair switched it to `repair.svg`.

Not done: job seeker job cards (Find Jobs) are outside the current scope. The uploaded photo route `employer.requests.image` is owner-only, so job seeker cards will need their own image route when that module is approved.

## 2026-12-27 - Employer job posts, Stage 3: Posted requests list, Close, Post another job (employer.requests.index, .close, .copy)

`resources/views/employer/requests.blade.php` now lists posts as rows divided by lines, with icons and no cards. Each row shows the industry, an Open or Closed status, title, tasks (with the "Others" text), place without the street, start, duration, workers, and pay with its unit. Old posts without address codes show their saved location text, and their tasks come from the legacy column when they have no task links (`ServiceRequest::taskNames()`, `place()`, `payLabel()`, `durationLabel()`).

- Close (`PATCH /employer/requests/{id}/close`) asks for confirmation in a dialog. It works only on the owner's post (404 otherwise). A closed post has no Edit link, `edit` redirects back with a message, and `update` returns 403.
- Post another job (`GET /employer/requests/{id}/copy`) opens a new form that copies only work setup, address, street, date and time, duration, meals, and transportation. A past start date is not copied. Another employer's post returns 404, and nothing is saved until Publish. After publishing, the list shows a line with a link to post another job, because the flash message hides after one second.
- The Applicants page, which is outside this update, now shows the post title and keeps its earlier panel style.

Verified: Close, ownership, copy fields, past-date handling, and old-post display are covered in `tests/Feature/ServiceRequestTest.php`. A browser run on the rendered list checked the confirm and cancel dialog, with no page-wide horizontal scroll at 320, 768, and 1280 px.

## 2026-12-27 - Employer job posts, Stage 2: grouped job post form (employer.requests.create, .edit)

The old 8 one-question steps were replaced by 5 grouped steps in `resources/views/employer/request-form.blade.php`: The job, Details and skills, Place and schedule, Workers and pay, and Review. Review shows answers by group, each with an Edit button. The form follows the account setup design, with an icon and line progress row, underlined fields, and choice rows. It has no cards.

- `resources/views/employer/request-wizard-script.blade.php` finds steps by name, not number, and opens the first step with a server error (Blade marks a step `data-invalid` from its own field names).
- Work setup shows only when every chosen task can be online. Online hides and disables the address. The address is prefilled from the employer profile and reloads through the new `GET /employer/requests/address-options` (`PhilippineAddress::choices()`); independent cities hide the city field.
- The description is prefilled from the chosen tasks' templates, one line each, or the industry template when a task has none or the text would pass 1,000 characters. "Others" alone leaves it empty. Typed text is never overwritten; a "Use suggested text" button appears instead.
- Skills are chips (up to 8, case-insensitive duplicates refused). The estimated total is display only: fixed = pay × workers, daily or hourly = pay × duration × workers. A daily or hourly mismatch with the duration unit blocks both step 3 and step 4.
- Server validation is in the new `app/Http/Requests/ServiceRequestRequest.php`, covering all the agreed rules. The start is compared with `now('Asia/Manila')` and saved as Philippine wall-clock time. Skills are reused regardless of letter case. `ServiceRequestController` sets `user_id` and `status` itself.
- Styles: the request block in `resources/css/landing.css` was rewritten around lines and icons, reusing the `setup-*` classes.

Verified: 51 tests pass on SQLite and on a temporary MariaDB 10.4.32 database (dropped afterward). They include a past Philippine time, a barangay from another city, an independent city with a city code, online with Plumbing plus Others (refused), online with Website Updates (accepted, address saved as null), a blank description (saved as null), the title, task, skill, duration, worker, pay, and pay-type rules, and ignored `user_id` and `status` input. A headless Chromium run covered 44 checks on the rendered form: step navigation and blocking, the task and Others behavior, description suggestions, skill chips, address prefill and reload, totals, online hiding the address, review groups and Edit, the edit page, and no page-wide horizontal scroll at 320, 768, and 1280 px. The production build passed.

## 2026-12-27 - Employer job posts, Stage 1 applied to the local database

Backed up `ekspertoApp` to `C:\xampp\backups\ekspertoApp-2026-12-27-before-job-posts.sql`, then ran the three `2026_12_27_*` migrations on it. Result: 24 industries, 201 tasks (77 can be online), and the one existing post linked to Shelf Restocking and Sales Booth Assistance, with status closed. No data was deleted.

## 2026-12-27 - Employer job posts, Stage 1: database (industries, tasks, skills, service_requests)

Approved job post update, Stage 1 of 3. `system.md` now lists employer job posts as in scope (new section 9) and no longer lists job posting as out of scope.

- New tables `industries`, `tasks`, `skills`, `service_request_task`, and `service_request_skill` (`2026_12_27_000001_create_job_catalog_tables.php`).
- New `service_requests` columns for title, industry, "Others" text, experience, work setup, PSGC address codes, street, duration, workers, pay type, materials, meals, transport, and status (`2026_12_27_000002_add_job_post_fields_to_service_requests.php`). The legacy `industry`, `tasks`, and `location` columns are now nullable and kept. `price` now means pay for each worker; no total is stored.
- `2026_12_27_000003_link_existing_service_requests_to_catalog.php` runs `IndustryTaskSeeder`, then links old posts to the new tables. It stops with an error, without partial changes, if a post has an unknown industry or task.
- `database/seeders/IndustryTaskSeeder.php` seeds 24 industries and 201 tasks from `app/Support/Industries.php`, plus "Others" for each industry, with the agreed `can_be_online` rules (77 tasks). Templates for 24 industries and 177 tasks are in `database/data/job-templates.php`; "Others" has none. The seeder is also called from `DatabaseSeeder` and is safe to re-run.
- Enums in `app/Enums` (`ExperienceLevel`, `WorkSetup`, `DurationUnit`, `PayType`, `MaterialsProvider`, `RequestStatus`); models `Industry`, `Task`, and `Skill`. `ServiceRequest` relations are `industryRecord` and `jobTasks`, named so they do not clash with the legacy `industry` and `tasks` columns, plus `skills`. `user_id` and `status` are not fillable.
- The current one-question form keeps working. `ServiceRequestController::save` now also sets `industry_id`, the title from task names, on-site, fixed pay, and syncs the task links.

Verified: 45 tests pass, with new `tests/Feature/JobCatalogMigrationTest.php` (seed counts, templates, online flags, old post linking, a past Philippine start becoming closed, an unmatched task stopping the migration) and updated `ServiceRequestTest`. On a MariaDB 10.4.32 copy of the local database, the migrations ran, rolled back, and ran again. The one existing post was linked to its two retail tasks and closed, since its start had passed. The copy was then dropped. `DATABASE.md` documents the new tables.

Not done: the migrations are not yet applied to the real `ekspertoApp` database, pending a backup and approval of the description templates. Stage 2 (grouped form) and Stage 3 (list, Close, Post another job) remain.

## 2026-12-26 - Back to Employer during first Job Seeker setup (account.setup.return-employer)

A verified personal employer who switched to Job Seeker for the first time was sent to account setup. They had no way back, because every employer route requires finished setup. The setup screen now shows a "Back to Employer" button beside Back. It appears only when `User::canReturnToEmployer()` is true: personal, not admin, Job Seeker mode with setup unfinished, Employer mode completed before, and employer verification verified. The new `POST /account/setup/return-employer` route (`EmployerSetupController::returnToEmployer`) checks the same condition on the server and returns 403 otherwise. It sets the mode back to employer, marks setup complete again, and keeps any Job Seeker answers already given, so the next switch resumes where the user stopped.

Files: `app/Models/User.php`, `app/Http/Controllers/EmployerSetupController.php`, `app/Http/Controllers/AccountSetupController.php`, `routes/web.php`, `resources/views/auth/setup.blade.php`, `resources/css/landing.css` (`.setup-navigation-start`), `tests/Feature/RegistrationTest.php`.

Verified: all 41 tests pass, including the extended switch flow (return, refused second return, resume at the next unanswered step) and a refusal test for a pending employer. The production build passed. The rendered setup screen was checked at 320, 768, and 1280 px: the two left actions stack at 320 px and Next stays visible. Not done: at 320 px the existing progress labels break mid-word ("Accou nt"), which was already the case before this change.

## 2026-12-26 - Initial GitHub push (dhonaa-wii/eksperto-app)

Initialized git on `main` and pushed the project to the public repo https://github.com/dhonaa-wii/eksperto-app. Commits use the GitHub noreply email. Verified before pushing that no staged file contained the app's secrets, and confirmed after pushing that `.env` and `.mcp.json` are absent on GitHub while `.env.example` is present.

## 2026-12-26 - Secrets kept out of version control (.gitignore)

Audited secret storage before a first GitHub commit. The project is not yet a git repository. App secrets (APP_KEY, MAIL_PASSWORD, GOOGLE_CLIENT_SECRET, seed password) live only in `.env`, which is already ignored, and `config/` reads them through `env()`. No hardcoded keys were found in `app`, `config`, `resources`, `routes`, `database`, or `tests`. Added `.mcp.json` (holds the Stitch Google API key) and `/.playwright-mcp` (local browser logs) to `.gitignore`. Before the first push, run `git status` to confirm neither `.env` nor `.mcp.json` is staged.

## 2026-12-16 - Reusable industry icons for landing and posted requests

Mapped all 24 industry categories, including Others, to distinct Material Symbols in `app/Support/Industries.php`. The shared `resources/views/components/industry-icon.blade.php` component renders the icon beside each category in `resources/views/landing.blade.php` and beside the selected industry on cards in `resources/views/employer/requests.blade.php`. Confirmed every symbol exists in the installed font. Browser checks compared the public industry grid with rendered sample posts for all categories at 320, 768, and 1280 px. All 40 tests and the production build passed.

## 2026-12-16 - Employer New request wizard and Posted request cards

Implemented one-question-at-a-time publishing and editing in `resources/views/employer/request-form.blade.php` and `request-wizard-script.blade.php`. Employers choose an industry and multiple tasks, adjust a copy of their registered address, set one Philippine service date and start time and a total peso price, optionally add a 1,000-character description and one image, then review and publish. The price step reserves space for an EKSPERTO recommendation.

Added owner-scoped post cards and applicant empty states under `resources/views/employer`, responsive styles in `resources/css/landing.css`, routes in `routes/web.php`, the ServiceRequest model and controller, and the service_requests migration. Applied the migration locally. Applicant submissions and calculated recommendations remain future work.

All 40 tests and the production build passed, including `tests/Feature/ServiceRequestTest.php` coverage for publishing, editing, private images, ownership and employer access, validation, and profile-address independence. Exercised the rendered wizard through review with two selected tasks and checked card fit at 320, 768, and 1280 px.

## 2026-12-16 - Request service matches the active Home tab

Updated `resources/views/jobseeker/layout.blade.php` to apply Home’s active class to Request service on both request routes. Both controls now share the background, text color, spacing, and underline rules in `resources/css/landing.css`. The production build passed. Browser comparisons using representative header markup confirmed matching active styles and underline geometry at 320, 768, and 1280 px, and no underline on hovered dropdown links.

## 2026-12-16 - Request service hover dropdown and active navigation

Updated `resources/views/jobseeker/layout.blade.php` and `resources/css/landing.css` so mouse hover opens the dropdown and either current request link highlights the parent with a pale blue background and teal underline. The dropdown items retain their hover background without an underline. The production build passed. Browser checks using the dropdown markup and both current-page states verified hover opening and dismissal, keyboard access, active styling, and horizontal fit at 320, 768, and 1280 px.

## 2026-12-16 - Posted request and New request pages

Linked both employer dropdown items in `resources/views/jobseeker/layout.blade.php` to distinct routes in `routes/web.php`. Both use the blank `resources/views/employer/requests.blade.php` view and the employer gate in `app/Providers/AppServiceProvider.php`. Laravel HTTP checks confirmed access for individual, business, company, and institution employers, guest redirects, Job Seeker denials, and empty page content. Browser checks with the rendered navigation confirmed both links open the correctly titled destination at 320, 768, and 1280 px.

## 2026-12-16 - Request service dropdown in the employer top bar

Updated `resources/views/jobseeker/layout.blade.php` and `resources/css/landing.css` with a Request service dropdown and a down chevron. Posted request and New request are disabled until their pages exist. Confirmed the dropdown renders for all four employer types and is absent in Job Seeker mode. The production build passed. Browser checks verified both options fit, Enter opens the dropdown, and Escape and outside interaction close it at 320, 768, and 1280 px.

## 2026-12-16 - Request service in the employer top bar

Added “Request service” after Home in `resources/views/jobseeker/layout.blade.php` using the existing disabled navigation pattern. A service-request destination is pending. Rendered the header for personal individual, personal business, company, and institution employers and confirmed the item appears for each and is absent in Job Seeker mode. The rendered employer header fit at 320, 768, and 1280 px.

## 2026-12-16 - Subtle corner rounding for profile and admin review cards

Updated `resources/css/landing.css` to give Job Seeker and Employer profile navigation and content cards, plus the admin account-type, application details, and review decision cards, a shared 3 px corner radius. The production build passed. Browser checks using representative markup and the built stylesheet confirmed the radius on all five card styles at 320, 768, and 1280 px with no horizontal page overflow.

## 2026-12-16 - Database composition

Added `DATABASE.md` with the local schema, account data organization, and application-level relationships. Verified all nine tables, 63 columns, indexes, and foreign key metadata against the configured database. All 11 migrations were applied.

## 2026-12-15 - Job Seeker work schedule checkboxes

Replaced schedule text entry with four multi-select options in `resources/views/auth/setup.blade.php` and `resources/views/jobseeker/edit-profile.blade.php`. Updated `AccountSetup` validation and `JobSeekerDashboardController` display formatting, including support for previously saved schedule text. Updated JobSeekerSetupTest and RegistrationTest. All 37 tests and the production build passed. Browser checks confirmed two schedules could be selected together at 320, 768, and 1280 px.

## 2026-12-15 - Job Seeker account setup availability and work schedule

Updated `app/Support/AccountSetup.php` and `resources/views/auth/setup.blade.php` to offer Immediate and Work schedule. Choosing Work schedule opens a required free-text question about available days and times. Updated the Job Seeker profile and dashboard controllers and edit-profile view to edit and display the schedule and retain previously saved availability labels. Updated JobSeekerSetupTest and RegistrationTest to exercise both setup paths. All 37 tests and the production build passed. Checked both setup screens at 320, 768, and 1280 px.

## 2026-12-15 - Oldest-to-latest Job Seeker work experience

Added `resources/views/components/work-experience.blade.php` to the setup and edit forms in `resources/views/auth/setup.blade.php` and `resources/views/jobseeker/edit-profile.blade.php`. Job seekers can append entries in chronological order. The forms submit the existing optional text field with one experience per line for profile and résumé use. Browser checks confirmed existing entries loaded and a third entry appeared last in the submitted data at 320, 768, and 1280 px. The production build and all 17 Job Seeker setup and registration tests passed.

## 2026-12-15 - Employer mode topbar navigation

Updated `resources/views/jobseeker/layout.blade.php` so Find Jobs, Applications, Job Orders, and Completed Projects appear only in Job Seeker mode. Rendered both modes with sample personal accounts. Browser checks confirmed the Employer navigation shows only Home with no page overflow at 320, 768, and 1280 px.

## 2026-12-15 - Admin topbar notification bell

Added a disabled notification bell beside the administrator dropdown in `resources/views/admin/dashboard.blade.php` using the Job Seeker bell styling. Adjusted narrow-screen spacing to fit the brand, bell, and dropdown on one row. Browser checks at 320, 768, and 1280 px confirmed the layout fit without page overflow. The production build passed.

## 2026-12-15 - Larger administrator name in the admin topbar

Updated `resources/views/admin/dashboard.blade.php` and `resources/css/landing.css` to increase the administrator name from 12 px to a responsive 14–16 px. The production build passed. Browser checks on the rendered topbar confirmed the full name fit at 320, 768, and 1280 px.

## 2026-12-15 - Admin Dashboard navigation link

Added Dashboard before Review Accounts in `resources/views/admin/dashboard.blade.php`. It opens the existing admin dashboard with an empty main area. Browser checks verified the current-page link, blank body, and no horizontal overflow at 320, 768, and 1280 px. All four admin dashboard and organization review feature tests passed.

## 2026-12-15 - Admin topbar profile dropdown

Updated `resources/views/admin/dashboard.blade.php` to show an A avatar and the name “administrator” with Settings and Log out in the dropdown. It shares `resources/views/components/profile-dropdown.blade.php` with `resources/views/jobseeker/layout.blade.php`. Browser checks on the rendered admin header verified the visible name, both menu actions, keyboard opening and dismissal, and menu fit at 320, 768, and 1280 px. The production build and all 14 admin dashboard, organization review, and Job Seeker feature tests passed.

## 2026-12-15 - Review Post removed from admin topbar

Updated the navigation in `resources/views/admin/dashboard.blade.php` to show only the Review Accounts link. Browser checks with sample header markup confirmed the link text and no page overflow at 320, 768, and 1280 px.

## 2026-12-15 - Job Seeker profile text aligned with photo

Updated `resources/css/landing.css` to align the name, role, bio, and Edit profile link with the portrait’s left edge. The production build passed. Browser checks with sample content measured the same left edge for all four text elements and the photo at 320, 768, and 1280 px.

## 2026-12-15 - Job Seeker profile overview divider removed

Removed the vertical border between the profile details and overall rating in `resources/css/landing.css`. The production build passed. Browser checks with sample markup confirmed a 0 px divider at 320, 768, and 1280 px.

## 2026-12-15 - Job Seeker profile photo left alignment

Left-aligned the overview portrait within the identity column in `resources/css/landing.css`. The production build passed. Browser checks with sample markup confirmed the portrait aligned with the column’s left edge at 320, 768, and 1280 px.

## 2026-12-15 - Job Seeker profile rating caption

Changed the caption beneath the five stars in `resources/views/jobseeker/profile.blade.php` to “pleys huldir” and verified the exact wording in the template.

## 2026-12-15 - Job Seeker profile rating moved to the right

Reordered the overview in `resources/views/jobseeker/profile.blade.php` and adjusted the divider and spacing in `resources/css/landing.css`. The identity and edit link appear on the left and the five-star placeholder on the right. The production build passed. Browser checks with sample profile data confirmed the column order, vertical centering, and no page overflow at 320, 768, and 1280 px.

## 2026-12-15 - Job Seeker profile overall rating placeholder

Updated `resources/views/jobseeker/profile.blade.php` and `resources/css/landing.css` to center five outlined stars and “Ratings coming soon” in the left column of the overview. The right column groups the portrait, name, Job Seeker label, optional bio, and Edit profile link. Browser checks with sample data confirmed vertical alignment and no page overflow at 320, 768, and 1280 px. The production build and all 10 Job Seeker feature tests passed. Rating collection and scoring remain future work.

## 2026-12-15 - My Portfolio removed from the Job Seeker top bar

Removed the My Portfolio navigation item from `resources/views/jobseeker/layout.blade.php`. Browser checks with sample header data confirmed the five remaining items and no page overflow at 320, 768, and 1280 px.

## 2026-12-15 - Job Seeker profile certificate preview borders

Removed the border from certificate image previews in `resources/views/jobseeker/profile.blade.php`. The production build passed. Browser checks using sample certificate markup and the built stylesheet confirmed a 0 px image border and no horizontal overflow at 320, 768, and 1280 px.

## 2026-12-15 - Employer Overview and Verification profile styling

Updated `resources/views/employer/profile.blade.php`, `resources/views/jobseeker/profile.blade.php`, and `resources/css/landing.css` to share profile navigation, spacing, heading styles, and responsive alignment. Employer profiles use white square-cornered cards with light gray borders and darker tab outlines. Browser checks covered Overview and Verification with sample company, institution, personal business owner, and personal individual profiles at 320, 768, and 1280 px. All 24 layout checks, 14 feature tests, and the production build passed.

## 2026-12-15 - Job Seeker profile card alignment and borders

Adjusted the profile sidebar’s sticky offset in `resources/css/landing.css` for the single-row and two-row site headers. Browser checks with a sample profile confirmed aligned card tops at 768 and 1280 px and stacked navigation at 320 px. Profile data cards use the lighter #C1C7CF outline and the tabs card retains #72787F. The production build passed.

## 2026-12-15 - Tighter Job Seeker profile card spacing

Updated `resources/css/landing.css` and `resources/views/jobseeker/profile.blade.php` to share a smaller responsive gap across the sidebar, profile cards, and work sections. Browser checks with sample cards measured 8 px gaps at 320 and 768 px and 12 px at 1280 px, with no page overflow. The production build passed.

## 2026-12-15 - Job Seeker profile active tab

Removed the active tab’s blue left stripe in `resources/css/landing.css`. Browser checks with sample navigation confirmed the pale blue selection background and bold label at 320, 768, and 1280 px. The production build passed.

## 2026-12-15 - Pale blue Job Seeker profile background

Removed the white body background override in `resources/css/landing.css`. Browser checks with sample markup confirmed the profile body matches the admin review background (#F6F9FF) behind white panels at 320, 768, and 1280 px. The production build passed.

## 2026-12-15 - Job Seeker profile styling

Updated `resources/views/jobseeker/profile.blade.php` and `resources/css/landing.css` to match the admin account review styling. The profile uses white panels, square corners, thin gray borders, and Material Symbols beside section headings. Section navigation scrolls horizontally on phones. Checked the rendered profile with sample data at 320, 768, and 1280 px for heading icons and page overflow. The production build and all 10 Job Seeker setup feature tests passed.

## 2026-12-15 - Remove the Application details card border

Removed the outer border around the admin account details card in `resources/css/landing.css`. Browser checks with sample markup confirmed a zero-width border at 320, 768, and 1280 px. The production build passed.

## 2026-12-15 - Admin accounts list top and left padding

Updated `resources/css/landing.css` to add responsive padding above the pending applications title and align the title, first column heading, and account names along the left edge. Browser checks with sample rows confirmed matching insets and no page overflow at 320, 768, and 1280 px. The production build passed.

## 2026-12-15 - White background for the admin accounts list

Updated `resources/css/landing.css` to give the pending applications table and its sticky header the shared white surface color. The production build passed. Browser checks with sample rows confirmed white backgrounds and no page overflow at 320, 768, and 1280 px.

## 2026-12-15 - Admin account review section headers

Updated `resources/views/admin/application.blade.php` and `resources/css/landing.css` to add decorative Material Symbols to the three section headings and use the Application details heading color for Supporting documents. Browser checks with sample markup confirmed matching navy text and no horizontal overflow at 320, 768, and 1280 px. The production build and both organization review tests passed.

## 2026-12-15 - White Application details background

Updated `resources/css/landing.css` to give Application details a white background and use the existing dark heading, label, and body colors. Verified the computed colors with sample markup at 320, 768, and 1280 px. The production build passed.

## 2026-12-15 - Application details card corners and organization name

Updated `resources/css/landing.css` to square the account information card and its header. Updated `resources/views/admin/application.blade.php` to show the submitted company or institution name alongside the existing personal employer business name field. Verified all three name labels and values with sample applications. Browser checks confirmed square corners and no horizontal page overflow at 320, 768, and 1280 px. The production build and six organization review and employer setup tests passed.

## 2026-12-15 - Separate Review decision card and inline supporting documents

Updated `resources/views/admin/application.blade.php` and `resources/css/landing.css`. The account card contains the application details and labeled inline document previews. Review decision has its own sticky white card with square corners, a black border, and the Account types heading style. Browser checks with sample data verified separate cards, inline PDF and image elements, sticky behavior, and no page overflow at 320, 768, and 1280 px. The production build and both organization review tests passed.

## 2026-12-15 - Application review header and sticky decision panel

Updated `resources/views/admin/application.blade.php` and `resources/css/landing.css` to align the application name and submission details on the right, opposite the shortened Back link. Review decision stays visible at the bottom on smaller screens and in the right column on desktop. Browser checks using the rendered template and sample data confirmed alignment, sticky positioning during scrolling, and no horizontal overflow at 320, 768, and 1280 px. The production build and both organization review tests passed.

## 2026-12-15 - Solid white Account types header

Set the heading background in `resources/css/landing.css` to the project's white surface color. Chrome verified #FFFFFF at 320, 768, and 1280 px. The production build passed.

## 2026-12-15 - Account types header background

Removed the heading fill in `resources/css/landing.css`. Chrome verified the transparent heading over the white tabs card at 320, 768, and 1280 px. The production build passed.

## 2026-12-15 - Circular review count badges

Updated `resources/css/landing.css` to center regular-weight counts in red circles that grow to fit additional digits. Chrome verified equal badge width and height for 0, 9, 20, and 9999, regular-weight numbers, and bold active tab labels at 320, 768, and 1280 px. The production build passed.

## 2026-12-15 - Red pending account count badges

Updated `resources/css/landing.css` to display pending counts on all three account-type tabs in white on red. Chrome verified the colors and page fit at 320, 768, and 1280 px. The production build passed.

## 2026-12-15 - Account types header inside the tabs card

Updated `resources/css/landing.css` to give the heading a full-width, padded header surface within the card border. Chrome verified that the header meets the inside edges and leaves 12 px before the first tab at 320, 540, 768, and 1280 px. The production build passed.

## 2026-12-15 - Account types heading for review tabs

Updated `resources/views/admin/review-accounts.blade.php` and `resources/css/landing.css` with a visible Account types heading that labels the navigation and spans the tab columns. Chrome verified the 12 px gap before the tabs, dividers, and page fit at 320, 540, 768, and 1280 px. The production build passed.

## 2026-12-15 - Review account tab dividers

Updated `resources/css/landing.css` with a light 1 px divider between adjacent tabs in the stacked and two-column layouts. Chrome verified the dividers and page fit at 320, 540, 768, and 1280 px. The production build passed.

## 2026-12-15 - Edge-to-edge review tab highlights

Updated `resources/css/landing.css` to square the active and hovered tab backgrounds and remove the horizontal gaps around the tabs. Chrome verified the blue states, square corners, and alignment with the card border at 320, 540, 768, and 1280 px. The production build passed.

## 2026-12-15 - Review account tabs card border color

Updated `resources/css/landing.css` to use the shared gray outline color for the tabs card border. Chrome verified the rendered color and square corners at 320, 768, and 1280 px. The production build passed.

## 2026-12-15 - Square corners for the review account tabs card

Updated `resources/css/landing.css` to square the outer corners of the account-type navigation card. Chrome verified a zero corner radius and horizontal fit at 320, 768, and 1280 px. The production build passed.

## 2026-12-15 - Personal employers review heading on one line

Updated `resources/css/landing.css` to keep the account type label on one line. Chrome verified that Personal employers extends rightward from the Date submitted column and is fully visible with that end of the table in view at 320, 768, and 1280 px. The production build passed.

## 2026-12-15 - Review account type aligned with Date submitted

Updated `resources/views/admin/review-accounts.blade.php` and `resources/css/landing.css` so the category icon starts at the same column edge as Date submitted within the sticky table header. Chrome verified alignment before and after scrolling at 320, 768, and 1280 px. The production build and six related tests passed.

## 2026-12-15 - Review queue account type spacing

Updated `resources/css/landing.css` to inset the account type and icon using the shared responsive review padding. Chrome measured right-side spacing of 16, 17, and 28 px at widths of 320, 768, and 1280 px respectively. All three layouts fit and the production build passed.

## 2026-12-15 - Review queue account type heading

Updated `resources/views/admin/review-accounts.blade.php` and `resources/css/landing.css` to show the selected account type with its category icon at the right edge of the queue header. The larger label stays smaller than the page title and wraps below it when space is limited. Chrome verified the alignment, font hierarchy, icon presence, and horizontal fit for all three categories at 320, 768, and 1280 px. The production build passed.

## 2026-12-15 - Single-column account information list

Updated `resources/views/admin/application.blade.php` so each application detail occupies its own row. Chrome verified one column and horizontal fit at 320, 768, and 1280 px, with the decision controls on the right at desktop width.

## 2026-12-15 - Account review decision buttons on the right

Updated `resources/views/admin/application.blade.php` and `resources/css/landing.css` to place the decision controls on the right within the shared card at desktop widths. Chrome verified the right column at 1280 px, stacked controls at 320 and 768 px, and a reachable confirmation button at each width. The production build and six related tests passed.

## 2026-12-15 - Account review card colors

Updated `resources/css/landing.css` with a navy application details section, cyan field labels, white values, and teal document and decision headings. Chrome verified the rendered colors and page fit at 320, 768, and 1280 px. The production build passed.

## 2026-12-15 - Single account information card on application review

Updated `resources/views/admin/application.blade.php` and `resources/css/landing.css` to group application details, supporting documents, and the decision form in one vertical card with section dividers. Chrome verified all three sections share one card at 320, 768, and 1280 px, with a pinned account heading, horizontal fit, and a reachable final rejection button. The production build and six related tests passed (162 assertions).

## 2026-12-15 - Selected application review layout

Updated `resources/views/admin/application.blade.php`, `admin/dashboard.blade.php`, and `resources/css/landing.css` to share the queue’s heading style and viewport spacing. The selected account name, type, status, submission date, and link back to its category stay above the scrolling details. Personal business names appear separately from the applicant name. Chrome verified the institution detail view at 320, 768, and 1280 px, including the category link, pinned heading, horizontal fit, scrollbar clearance, and fully visible rejection button. The production build and six related tests passed (162 assertions).

## 2026-12-15 - Review Accounts scrollbar clearance

Added end padding to the action cells in `resources/css/landing.css`. Chrome measured 20 px between every Review link and the scrollable area's right edge at 320, 768, and 1280 px with the action column in view. The production build passed.

## 2026-12-15 - Review Accounts continuous list and bottom spacing

Updated `OrganizationReviewController.php` and `review-accounts.blade.php` to show all pending accounts for the selected type in submission order, without pagination. Updated `admin/dashboard.blade.php` and `landing.css` to size the table to the space below the navigation and heading. Chrome confirmed all 20 institutions appear in one list, the heading and column headers stay pinned, and the last row is fully visible after scrolling at 320, 768, and 1280 px. The production build and six related tests passed (162 assertions).

## 2026-12-15 - Review pending applications heading and sticky table headers

Updated `resources/views/admin/review-accounts.blade.php` to use “Review pending applications” as the single page heading. Updated `resources/css/landing.css` so the list scrolls below the heading with sticky column headers. Chrome verified that rows move, both headings stay in place, and the page fits at 320, 768, and 1280 px. The production build and both organization review tests passed (56 assertions).

## 2026-12-15 - Review Accounts institution scroll preview

Added 15 pending institution accounts to the local MySQL users table, each labeled `(Sample)`, for previewing the review list. Verified that `OrganizationReviewController` renders 20 pending institutions across two pages with 10 Review links on each. Only local data and this progress log changed.

## 2026-12-15 - Personal employer business name and Review alignment

Updated `resources/views/admin/review-accounts.blade.php` to display the submitted business name for personal business owners and “Not applicable” for non-owners. Updated `resources/css/landing.css` to align Review at the right edge of each row. Extended `EmployerSetupTest.php` to verify the owner's business name. Six related tests passed (162 assertions), the production build passed, and Chrome verified all three tabs at 320, 768, and 1280 px.

## 2026-12-15 - Personal employer review columns

Updated `resources/views/admin/review-accounts.blade.php` to render Representative name only for companies and institutions. Updated the column sizing in `resources/css/landing.css`. The production build passed. Chrome verified four aligned columns for personal employers and five for each organization tab at 320, 768, and 1280 px.

## 2026-12-15 - Review Accounts text-only Review link

Removed the arrow beside each Review link in `resources/views/admin/review-accounts.blade.php`. Chrome verified the text-only links and page fit at 320, 768, and 1280 px.

## 2026-12-15 - Review Accounts column alignment

Updated `resources/views/admin/review-accounts.blade.php` and `resources/css/landing.css` to use one table with shared column headers and top-aligned cells. Narrow screens scroll within the table. Chrome checked every row against its headers on all three populated tabs at 320, 768, and 1280 px and confirmed the page fits each width. The production build and six review and employer tests passed.

## 2026-12-15 - Review Accounts representative name and industry columns

Updated `resources/views/admin/review-accounts.blade.php` and `resources/css/landing.css` to display representative name and industry alongside each pending account. Personal employers show “Not applicable” for representative, and missing industries show “Not provided.” The production build and six review and employer tests passed (160 assertions). Chrome checked all three populated tabs at 320, 768, and 1280 px with no page overflow.

## 2026-12-15 - Review Accounts list dividers

Updated `resources/css/landing.css` to use the darker outline color for the 2 px heading rule and 1 px row separators. The production build passed. Chrome verified divider colors, widths, and page fit at 320, 768, and 1280 px.

## 2026-12-15 - Review Accounts flat application list

Removed the list card and tinted heading from `resources/views/admin/review-accounts.blade.php` and `resources/css/landing.css`. The heading and rows now align directly on the page with horizontal dividers. The production build passed. Chrome verified the populated list at 320, 768, and 1280 px with a transparent background, no outer border, and no page overflow.

## 2026-12-15 - Review Accounts local sample registrations

Added five pending personal employers, five companies, and five institutions to the local users database for previewing the queue. Display names end in `(Sample)`. Verified that all 15 sample names and their Review links appear in the appropriate lists. Sample registrations have varied submission dates and no uploaded documents.

## 2026-12-15 - Review Accounts active tab stroke

Removed the active tab’s left inset shadow from `resources/css/landing.css`. The production build passed. Chrome checked the selected tab at 320, 768, and 1280 px and confirmed bold text with no left border or shadow.

## 2026-12-15 - Review Accounts tab hover

Updated `resources/css/landing.css` so account-type tabs use a pale blue hover background, with a deeper blue for the selected tab. The production build passed. Chrome verified background changes and underline removal for both states at 320, 768, and 1280 px.

## 2026-12-15 - Review Accounts tab icons

Restored the person, business, and institution icons beside the tab labels in `resources/views/admin/review-accounts.blade.php`. Updated `resources/css/landing.css` to stack tabs on narrow phones. Chrome verified icon, label, and count alignment at 320, 768, and 1280 px. The production build and both organization review tests passed.

## 2026-12-15 - Remove All types from Review Accounts

Updated `OrganizationReviewController.php` and `review-accounts.blade.php` to show three account-type tabs and open Personal employers by default. Updated `OrganizationReviewTest.php` for the default queue. Six related tests passed (160 assertions). Chrome verified the three tabs, default selection, and page width at 320, 768, and 1280 px.

## 2026-12-15 - Review Accounts combined queue and account type tabs

Replaced the queue banner and stacked sections with a compact title and one paginated list in `resources/views/admin/review-accounts.blade.php`. All types opens by default. The four navigation links show pending counts and select the visible list. `OrganizationReviewController.php` filters before pagination, and `resources/css/landing.css` places the tabs on the left at tablet and desktop widths and above the list on phones.

Updated `OrganizationReviewTest.php` and `EmployerSetupTest.php` for combined, filtered, and empty results. Six tests passed (159 assertions), the production build passed, and Chrome verified all four filters and page width at 320, 768, and 1280 px.

## 2026-12-15 - Admin Review Accounts queue and verification decision

Redesigned the page bodies in `resources/views/admin/{dashboard,review-accounts,application}.blade.php` and `resources/css/landing.css`. The queue shows total and per-type pending counts, submission dates, request types, and review links. The application page groups applicant details, expandable documents, and decisions. Reject opens a required applicant-facing reason and confirmation. Updated `OrganizationReviewController.php` to provide full pagination counts and keep pagination links anchored to the relevant group.

The production build and 12 admin, organization review, and employer feature tests passed (467 assertions). Chrome checked both rendered pages and the required rejection reason at 320, 768, and 1280 px with no horizontal overflow. Decision tests used isolated accounts.

## 2026-12-15 - Job seeker profile Job preferences

Updated `app/Http/Controllers/JobSeekerDashboardController.php` and `resources/views/jobseeker/profile.blade.php` to group preferred industry, tasks, work location, and availability under one Job preferences heading and navigation link. Older profiles can still display their saved preferred job. Skills and Work experience share a two-column layout on wider screens. All 10 job seeker feature tests passed (337 assertions), and the production build passed. Chrome verified the four fields, a single navigation link, and no page overflow at 320, 768, and 1280 px.

## 2026-12-14 - Compact employer verified badge

Updated `resources/css/landing.css` to give the employer verification badge a lighter blue, 13px text, a 16px icon, and a 2px gap below the name. The production build passed. Chromium checked sizing, spacing, and page width for all four employer profile variants at 320, 768, and 1280 px.

## 2026-12-14 - Personal employer Edit profile alignment

Updated `resources/views/employer/profile.blade.php` to right-align Edit profile for personal employers without a business, matching the other employer profiles. Chromium verified alignment and page width at 320, 768, and 1280 px. All four employer profile tests passed.

## 2026-12-14 - Personal employer verification badge below name

Updated `resources/views/employer/profile.blade.php` to center the Verified employer link directly below the name for personal employers without a business. Chromium confirmed its placement and verification destination at 320, 768, and 1280 px. All four employer profile tests passed (303 assertions).

## 2026-12-14 - Edit profile link typography and icon

Removed the pencil icon from `resources/views/components/edit-profile-link.blade.php` and applied the job seeker’s 0.875rem font size in the shared link. Removed the previous job seeker link and icon rules from `resources/css/landing.css`. Chromium component checks confirmed 14px text and a tap target at least 44px tall at 320, 768, and 1280 px. The production build and all 37 tests passed.

## 2026-12-14 - Employer profile Edit profile link alignment

Updated `resources/views/employer/profile.blade.php` to right-align Edit profile for companies, institutions, and personal employers with a business. Chromium verified the link position and page width for all four employer variants at 320, 768, and 1280 px. All four employer profile feature tests passed (303 assertions).

## 2026-12-14 - Employer profile verification badge and portrait alignment

Updated `resources/views/employer/profile.blade.php` and `employer/verification-link.blade.php` to place the verification link directly below the business, company, or institution name. Personal business owners now use the same left-aligned portrait and name row as company representatives. Individual employers without a business keep the centered portrait and name.

Checked all four rendered profile variants in Chromium at 320, 768, and 1280 px for positioning and horizontal overflow. All 37 tests passed (1,137 assertions).

## 2026-12-14 - Account login investigation and PHPUnit database isolation

Found three local MariaDB users, including the reseeded admin. The earlier test run with cached local configuration likely rebuilt the local tables through RefreshDatabase. The project SQLite file contains zero users. MariaDB binary logging is off, and an EKSPERTO database dump was not found in the project or the standard locations checked. Recovery of earlier accounts is pending a backup.

Updated phpunit.xml to select a separate test configuration cache path and force SQLite in memory. Verified the resolved testing connection before running the suite. All 37 tests passed (1,137 assertions), and the local user and admin counts stayed at three and one.

## 2026-12-14 - Restore missing local admin account

Confirmed the seeded admin account was absent from the local database. Ran only `database/seeders/LocalAdminSeeder.php` and verified that Laravel accepted the configured credentials and that the account has verified email and admin access. The cause of the missing row is unconfirmed.

## 2026-12-14 - Automotive and Motorcycle Services

Added Automotive and Motorcycle Services and its 14 requested tasks to the shared catalog in `app/Support/Industries.php`. The landing page, account setup, and profile editing use this catalog.

Verified the task order and confirmed that preference validation accepts all 14 tasks and rejects Carpentry for this industry. All 37 tests passed (1,137 assertions) with Laravel's local configuration cache bypassed for testing.

## 2026-12-13 - Expanded industry catalog and Others option

Updated Industries.php with the 22 supplied industries and their tasks. Employer and seeker industry dropdowns include Others. Each seeker task group offers an Others checkbox. Setup and profile editing preserve previously saved tasks for their original industry. Updated the landing page sample categories and the registration and seeker test fixtures.

All 37 tests passed (1,137 assertions). Verified that a retired task can be retained by its existing owner and is rejected as a new preference. Chromium checked setup, profile editing and landing page widths at 320, 768 and 1280 px and confirmed switching to Others works.

## 2026-12-13 - Restore localhost homepage and login page

MariaDB accepted read queries, but writes to the Laravel sessions table stalled for several minutes. Switched the local .env session driver to file and refreshed the local Laravel configuration cache. Added storage/framework/sessions/.htaccess and updated its .gitignore to keep Apache from serving session files under the XAMPP document root. Existing browser sessions require a fresh login.

Verified HTTP 200 on the homepage and login page via Apache, session continuity between two login-page requests, and HTTP 403 on a direct request to a file in the session directory. The underlying MariaDB write stall remains undiagnosed. Authenticated account updates were not tested.

## 2026-12-13 - Industry catalog and industry-specific job preferences

`Industries.php` supplies the 14 industries and their tasks for account setup, profile editing and the public industry list. Employers with a business, companies and institutions choose an industry. Personal employers without a business can select or clear it. `components/job-preference.blade.php` shows task checkboxes for the selected industry in job seeker setup and profile editing. Both controllers validate at least one matching task. The profile and resume display saved preferences, including legacy preferred jobs until replaced. Employer task selection belongs to the future job posting module.

Updated employer, job seeker and registration feature tests. All 37 tests passed (1,137 assertions) and the production build succeeded. Chromium verified industry switching, clearing stale checkboxes and page width on the preference screens at 320, 768 and 1280 px. The public landing page also fit at those widths.

## 2026-12-13 - Complete Job Seeker Edit profile fields

JobSeekerProfileController and jobseeker/edit-profile.blade.php now support updating nationality, education, preferred job, preferred work location, availability, skills and experience using the account setup validation rules. The editor links directly to the existing photo and certificate controls. JobSeekerSetupTest checks the new inputs, saved values and clearing an optional field. All 37 tests passed (1,121 assertions), the production build passed, and Chromium confirmed the rendered form fits at 320, 768 and 1280 px.

## 2026-12-13 - Centered personal employer profile photo

Updated resources/views/employer/profile.blade.php to center the portrait above the name in personal employer mode. A browser check of the profile card with production CSS measured zero horizontal offset from center at 320, 768 and 1280 px. The production build and all four EmployerProfileTest tests passed.

## 2026-12-13 - Fixed Job Seeker profile photo circle size

Updated landing.css to give the Job Seeker portrait a fixed 6rem square frame and fit the uploaded image inside it. The production build passed. Chromium checks at 320, 768 and 1280 px confirmed the same circle dimensions before and after loading tall, wide and square photos, and verified that the pencil opens the file picker.

## 2026-12-13 - Shared personal account profile photo and top bar avatar

PersonalProfilePhoto resolves a single owner-scoped portrait for both modes. Existing accounts use the job seeker photo first, then the employer portrait if available. Uploading from either profile replaces the shared photo. Updated the employer and job seeker controllers, setup photo retention, profile views, resume and top bar avatar.

EmployerProfileTest verifies switching modes, replacing the portrait from both profiles, legacy photo cleanup, and matching profile and top bar image URLs. All 37 tests passed (1,107 assertions) and the production build succeeded. Chromium verified the top bar photo at 320, 768 and 1280 px.

## 2026-12-13 - Employer Edit profile link matches job seeker overview

Moved Edit profile into the employer overview beneath the identity and verification badge. The employer and job seeker profile views now use the same edit-profile-link Blade component to open their shared section-based editor. Chromium checks opened the employer editor and returned with Cancel at 320, 768 and 1280 px. All 36 tests passed (1,084 assertions).

## 2026-12-13 - Stable employer portrait and logo sizes after upload

Updated landing.css to position the uploaded image inside its existing circular frame independently of the image's dimensions. The production build passed. Chromium checks compared empty frames with wide, tall and square images at 320, 768 and 1280 px. Both frame dimensions stayed constant, each image filled its frame, and the upload pencils opened the file picker.

## 2026-12-13 - Employer profile photo circle sizes and pencil positioning

Updated landing.css to enlarge employer portraits to 68–76 px and logos to 88–96 px. The portrait and logo pencils sit on the lower-right rim, with a 44 px touch target. The cover pencil sits inside the lower-right corner.

The production build passed. Chromium checks at 320, 768 and 1280 px confirmed circular sizing with tall images, page width and file picker access from all three pencils.

## 2026-12-13 - Direct employer profile photo uploads

Updated EmployerProfileController, the employer profile and photo-pencil views, and landing.css. Choosing a portrait, logo or cover from its pencil submits that photo and returns to the overview. Removed the Photos tab and redirected its old URL to the overview. The JavaScript-free fallback saves from the same photo slot.

Updated EmployerProfileTest. All 36 tests passed (1,084 assertions) and the production build succeeded. Chromium checks confirmed that each pencil opened the picker and file selection submitted the matching form at 320, 768 and 1280 px.

## 2026-12-13 - Edit employer profile and photo pencils

Added Edit profile for personal employers with and without a business, companies and institutions. EmployerProfileController and the shared edit-profile view use PhilippineAddress dropdowns for the applicable address. Contact, address, industry and website edits save immediately. Name edits enter the existing PESO review queue. OrganizationReviewController and the review and pending views support comparing names, applying approved changes and restoring prior access after rejection. User and the setup and job seeker controllers preserve the reviewed employer name across personal account modes.

Updated the employer profile, photo-pencil partial, web routes and landing.css. Every applicable portrait, logo and cover has an edit pencil, including empty photo slots. EmployerProfileTest covers all four account types, invalid addresses, protected endpoints, and approval and rejection. All 36 tests passed (1,063 assertions) and the production build succeeded. Chromium checks covered the edit form, overview and Photos at 320, 768 and 1280 px and opened the file picker from each overview pencil.

## 2026-12-13 - Business address dropdowns in employer setup

Updated AccountSetup, PhilippineAddress, AccountSetupController and the shared setup view to collect a separate business address using dependent Philippine location dropdowns and optional street details. EmployerProfileController and the admin application view display the selected place names and support previously saved typed addresses.

EmployerSetupTest covers invalid selections, the independent-city path and preservation of the job seeker's home address. All 35 tests passed (947 assertions). The business address dropdown fit at 320, 768 and 1280 px in Chromium.

## 2026-12-13 - Employer profile side tabs and optional photos

Added Overview, Verification and Photos at /employer/profile. EmployerProfileController and the employer profile view present account-specific organization information and reviewed document labels. Individual employers see their identity badge, employer address and portrait. Organization profiles also support a cover and logo. Images are private, owner-scoped uploads with validated types and replacement cleanup.

Updated User, AccountSetupController, routes/web.php, the account view, shared dashboard layout and landing.css for access, navigation, responsive layout and photo retention during mode changes. Added EmployerProfileTest. All 35 tests passed (928 assertions) and the production build succeeded. Chromium checks exercised all three tabs for company and individual profiles at 320, 768 and 1280 px, including allowed photo controls and page overflow.

## 2026-12-13 ? Employer account setup, industry dropdown and verification

Updated AccountSetup, AccountSetupController, EmployerSetupController and the setup views for personal employers, companies and institutions. Organization questions use type-specific labels and collect industry, contact details and an optional website or social page. Personal business owners supply a separate business address. Personal employers without a business upload only the photo holding a valid ID. Profile imagery is outside setup.

Updated User, RequireAccountSetup, web routes, the pending status view, admin application details and the personal employer profile. Newly registered personal employers submit private documents for review before dashboard access. An approved personal employer sees a Verified employer badge. Updated CompanySetupTest, InstitutionSetupTest, EmployerSetupTest and RegistrationTest. The full 33-test suite passed. Browser checks of the industry, link and ID upload controls passed at 320, 768 and 1280 px. The full employer profile layout, side tabs and optional photo management are deferred to the profile phase.

## 2026-12-13 — Update loading dialog matches mode switching

Shared the centered loading dialog, backdrop and animated icon ring between mode switching and update submissions. Updated flash-status, mode-switch-loading, landing.css and the relevant account, authentication and profile forms to show action-specific icons. Browser checks at 320, 768 and 1280 px verified modal positioning, the camera icon and reduced-motion behavior. The production build and all 33 tests passed.

## 2026-12-13 — Centered loading and update confirmation

Updated flash-status, landing.css, and the jobseeker, admin and account/authentication form views. Update submissions show a centered white notice with an action label and a reduced-motion-aware spinner. After a successful redirect, the server confirmation appears at the same center point for one second. Verified both states at 320, 768 and 1280 px. The production build and all 33 tests passed.

## 2026-12-13 — Bottom-center update notifications

Updated the flash-status and mode-switch-confirmation components to share a white, bordered notification with dark text in landing.css. Verified bottom placement, white background and one-second flash dismissal at 320, 768 and 1280 px. The production build and all 33 tests passed.

## 2026-12-13 — Profile side tabs scroll indicator

Added a shared profile-sections Blade component for the profile and edit-profile views. The tabs mark the current section with a teal rail and selected background as the page scrolls. Short viewports allow the tab list to scroll independently. Updated landing.css and built the production assets. All 33 tests passed. Verified section tracking, local tab scrolling, and page width at 320, 768, and 1280 px.

## 2026-12-13 — One-second floating update confirmations

Changed the flash-status component to display confirmations at the top center for one second. Updated its auth-card and admin review usages. Browser checks at 320, 768 and 1280 px verified the notice disappears at 1,000 ms and the main content stays in position. The production build and all 33 tests passed.

## 2026-12-13 — Automatically dismiss update confirmations

Added the shared flash-status Blade component to the profile, resume, account, authentication, and admin review views. Session confirmations disappear after five seconds. Verified dismissal at 320, 768, and 1280 px, including that a separate validation alert stayed visible. All 33 tests passed (750 assertions).

## 2026-12-12 — Resume tab inline editing and OJT resume format

Updated JobSeekerDashboardController, ResumeFields, routes/web.php, the jobseeker resume and profile views, and landing.css. The resume uses the supplied sample's Letter page size, uppercase section headings, objectives, personal information, school history, technical and soft skills, contact block, and applicant name line. Saved profile details prefill the document. Jobseekers can edit resume text directly and save changes to their encrypted account data. The PDF uses the saved values and omits blank optional fields.

JobSeekerSetupTest covers save validation, partial updates, clearing a field, access control and PDF download. All 33 tests passed (750 assertions) and the production build succeeded. Verified school history and signature text in a sample PDF. Browser checks at 320, 768 and 1280 px confirmed the layout fits and Save appears after editing and disappears after reverting.

## 2026-12-12 — Complete jobseeker resume from profile information

Expanded the Resume tab and PDF to use the saved profile photo, full address, nationality, employment status, availability, preferred work location, and certificate count alongside the existing contact and professional details. The applicant can include birth date, sex, legal working age, and disability information before downloading. Certificate titles are unavailable in the stored profile.

Updated JobSeekerDashboardController, the profile and resume Blade templates, landing.css, and JobSeekerSetupTest. All 32 tests passed (731 assertions), including PDF download with a saved photo. The production build passed. The resume preview fit at 320, 768, and 1280 px with a 44 px download control.

## 2026-12-12 — Job Seeker profile Resume tab and PDF download

Added a private Resume tab to the profile sidebar. The preview and named A4 PDF share a single-column document with contact information, target role, summary, experience, skills, and education from the current profile. Empty sections are omitted. Changes cover routes/web.php, JobSeekerDashboardController, the jobseeker profile and resume Blade views, landing.css, the Dompdf Composer dependency, and JobSeekerSetupTest.

All 32 tests passed (717 assertions), including download and access checks. The production build passed. Browser checks at 320, 768, and 1280 px confirmed the preview fits and the download control is 44 px tall. A two-page sample PDF preserved selectable text through the final education section. Composer reported advisories in four existing dependencies, outside the resume change.

## 2026-12-12 — Certificate Delete menu styling

Updated the Job Seeker profile view and landing.css to align the trash icon and Delete label on one line inside a compact menu below the three-dot control. Added hover and keyboard-focus highlighting. Verified the 44 px action height and on-screen positioning at 320, 768, and 1280 px. The production build and all nine Job Seeker tests passed.

## 2026-12-12 — Certificate gallery rows and delete menu

Updated the Job Seeker profile to display one certificate per row with an upper-right options menu that reveals Delete on hover or activation. Added an authenticated delete route and owner-scoped removal in JobSeekerMediaController. JobSeekerSetupTest checks authorization, private file removal, and that retrying the same request preserves the remaining certificate. All 32 tests passed (697 assertions) and the production build succeeded. Browser checks confirmed the single column and menu behavior at 320, 768, and 1280 px.

## 2026-12-12 — Smaller Upload certificates button

Reduced the visible button height to 32 px in the Job Seeker profile view while retaining a 44 px tap target. Verified right-side alignment and no horizontal overflow at 320, 768, and 1280 px. The production build and all nine Job Seeker tests passed.

## 2026-12-12 — Job Seeker profile portrait and certificate upload alignment

Updated the profile view and landing.css to enlarge the Job Seeker portrait from 80 to 96 px, restore the role above Edit profile, and align the upload control with the Certificates heading. Narrow screens use an upload icon with an accessible label. Verified alignment and no page overflow at 320, 768, and 1280 px. The production build and all nine Job Seeker tests passed.

## 2026-12-12 — Job Seeker profile photo, bio, work details, and certificates

Updated the Job Seeker profile and edit views, dashboard and profile controllers, and landing.css. The portrait has a lower-right pencil for photo uploads, and Edit profile saves an optional bio. The profile groups personal, address, contact, location and availability details, followed by three responsive columns for job preferences, skills and work experience. The certificate gallery includes existing setup uploads, image previews, PDF links and an upload control.

Added authenticated media routes and JobSeekerMediaController to store and serve the current user's private files. JobSeekerSetupTest covers photo replacement, certificate rendering, owner access, denied access, and bio persistence. The production build and all 32 tests passed (689 assertions). Browser checks at 320, 768 and 1280 px confirmed no horizontal overflow, a 44 px photo control, and one or three work columns as appropriate.

## 2026-12-12 — Job Seeker setup uses the registered email automatically

Removed the email confirmation question from AccountSetup and the setup view. Contact number now leads directly to nationality. Updated SYSTEM.md, JobSeekerSetupTest, and RegistrationTest. All 31 tests passed (670 assertions), including first-time setup and switching from Employer mode.

## 2026-12-12 — Expanded one-question Job Seeker account setup

Reordered personal and contact questions, added confirmation of the registration email and nationality, and retained the conditional disability questions after the legal working age declaration. Removed civil status from setup and profile controls. Added educational attainment, a starter preferred-job dropdown, nearby/anywhere work location, availability to start, optional skills and experience, and up to five optional private certificate uploads (PDF, JPG, or PNG, 5 MB each). Saved setup answers resume at the next missing question. Completed accounts keep dashboard access.

Updated SYSTEM.md, AccountSetup, AccountSetupController, the setup and profile views/controllers, RegistrationTest and JobSeekerSetupTest. The production build and all 31 tests passed (677 assertions). Browser checks covered email confirmation, a dropdown, work-location radios, optional text, and adding another certificate at 320, 768, and 1280 px. All five screens fit those widths after the fonts loaded.

## 2026-12-12 — Mode switch loading and confirmation

Added a centered navy and teal loading dialog to the dashboard, account settings, and approved employer setup switch controls. The ring respects reduced motion. EmployerSetupController flashes the new mode after saving the switch. The dashboard and setup layouts display a one-second confirmation using shared Blade components. Updated landing.css and RegistrationTest.

The production build and all 30 tests passed (610 assertions). Browser checks at 320, 768, and 1280 px confirmed centering in both directions and automatic confirmation dismissal. The reduced-motion check showed a static indicator.

## 2026-12-12 — Admin Review Accounts and local email verification

Updated OrganizationReviewController so the pending applications query follows the configured email verification requirement. The local database contained one pending Personal Employer application excluded by the old email filter. EmployerSetupTest now checks that the email requirement filters the application when enabled and that admins can list and open it when disabled. All 30 tests passed (607 assertions).

## 2026-12-12 — Remember completed Personal account modes when switching

Updated EmployerSetupController to remember the completed mode before switching and AccountSetupController to retain that history while the user finishes the other mode. Personal Employers can complete Job Seeker setup once and return directly to either dashboard. First-time employer applications from Job Seeker mode still follow the existing review flow.

Extended RegistrationTest to cover completing both modes from an employer registration, switching back and forth, and retaining the saved address. All 29 tests passed (602 assertions). Older accounts without recorded mode history rely on the saved setup answers and employer approval status.

## 2026-12-12 — Employer dropdown width for Switch to Job Seeker

Updated the shared dashboard layout and `resources/css/landing.css` to size the employer menu to its content. Browser checks at 320, 768, and 1280 px confirmed the switch label occupies one line and fits inside the on-screen menu. The production build and all seven registration tests passed.

## 2026-12-12 — Personal Employer profile and mode-switch dropdown

Added Profile and Switch to Job Seeker to the Personal Employer account menu. The private employer profile displays the signed-in user's saved contact and account details. Newly registered employers switching modes resume the Job Seeker setup with their existing name and phone number. Returning verified employers retain their existing switch flow.

Updated the shared dashboard layout and profile view, web routes, JobSeekerDashboardController, EmployerSetupController, and RegistrationTest. All 29 tests passed (585 assertions). Checked both menu actions on the rendered profile at 320, 768, and 1280 px.

## 2026-12-12 — Personal Employer dashboard after registration

Personal Employers now land on `/employer/dashboard` after completing setup. The employer route uses the existing Job Seeker dashboard layout with the Employer label and mode-appropriate account menu. Updated User, web routes, JobSeekerDashboardController, the dashboard and layout views, RegistrationTest, and EmployerSetupTest. All 29 tests passed (575 assertions), including the employer registration redirect and denial of Job Seeker profile access. Checked the rendered employer dashboard at 320, 768, and 1280 px with no page-level horizontal overflow.

## 2026-12-12 — Local registration email verification switch

Set `EMAIL_VERIFICATION_REQUIRED=false` in the local `.env`. Set it to `true` to restore verification. The auth config requires verification outside the local environment. Updated User, RegistrationController, EmailVerificationController, the verified middleware alias in bootstrap/app.php, and RequireEmailVerification so development registrations proceed to setup without sending a code or marking the email verified. The example environment keeps verification enabled.

Confirmed the effective local setting with Artisan. All 29 tests passed (572 assertions), including a RegistrationTest covering skipped delivery, setup access, and restored enforcement for the same account.

## 2026-12-12 — Larger Edit profile label and pencil

Adjusted the Edit profile link in `resources/css/landing.css` to a 14 px label, 16 px pencil, and 6 px gap at the default font setting. The production build passed. Browser checks at 320, 768, and 1280 px confirmed both sizes and the 44 px tap target.

## 2026-12-12 — Smaller Edit profile label and pencil

Updated `resources/css/landing.css` to reduce the Edit profile label to 12 px, the pencil to 14 px, and the gap to 4 px at the default font setting. The production build passed. Browser checks at 320, 768, and 1280 px confirmed both font sizes and a 44 px tap target.

## 2026-12-12 — Edit profile pencil icon

Added a decorative Material Symbols pencil beside the Edit profile link in `resources/views/jobseeker/profile.blade.php`. All seven Job Seeker setup tests passed. The link retained its accessible name and 44 px height in layout checks at 320, 768, and 1280 px.

## 2026-12-12 — Edit Job Seeker profile

Added Edit profile beneath the profile summary. The single-column form uses the saved setup answers, left-side section links, dependent Philippine address choices, and conditional disability fields. Saving validates the answers, updates the signed-in user's profile and contact details together, and returns to the profile. Cancel returns without saving.

Updated the profile routes, JobSeekerProfileController, profile and edit-profile views, landing.css, and JobSeekerSetupTest. The production build and all 28 tests passed (558 assertions), including successful edits, invalid addresses, protected account mode, and access restrictions. Checked the blank form layout at 320, 768, and 1280 px.

## 2026-12-12 — Job Seeker profile tabs on the left

Updated `resources/css/landing.css` to place the section links in a compact left sidebar beside the single column of profile details. The production build passed. Browser checks of a blank layout confirmed left-side navigation, one detail column, and no horizontal overflow at 320, 768, and 1280 px.

## 2026-12-12 — Single-column Job Seeker profile

Updated `resources/css/landing.css` to place section navigation above the centered profile summary and show one detail field per row at every width. The production build passed. Browser checks of a blank profile layout confirmed one column and no horizontal overflow at 320, 768, and 1280 px.

## 2026-12-12 — Plain Job Seeker profile layout

Removed the cover banner from `resources/views/jobseeker/profile.blade.php` and the section card backgrounds, outlines, and rounded corners from `resources/css/landing.css`. Headings, spacing, and thin rules separate the saved details. The production build and all 28 tests passed. Checked a blank profile layout at 320, 768, and 1280 px.

## 2026-12-12 — Job Seeker profile page and section navigation

The Profile menu now opens a private, read-only page with a centered photo placeholder, a name and employment summary, and sections for personal, contact, address, and account setup answers. Added the profile route and view, shared the Job Seeker dashboard layout, and updated JobSeekerDashboardController, landing.css, and JobSeekerSetupTest.

The production asset build succeeded and all 28 tests passed (536 assertions). A blank layout fixture fit at 320, 768, and 1280 px with the portrait centered.

## 2026-12-12 — Profile option in the Job Seeker dropdown

Added Profile above Switch to employer in `resources/views/jobseeker/dashboard.blade.php`. It links to the signed-in user's name and email in `resources/views/account.blade.php`. Checked that the link fits the dropdown at 320, 768, and 1280 px with the menu opened by keyboard.

## 2026-12-09 — Inline document previews in Admin Review Accounts

Updated the admin application view and OrganizationReviewController to display uploaded JPG and PNG images directly and embed PDFs under their document labels. The private document route checks the pending application, document key, file location, and content type before serving an inline response.

Updated the organization review and employer setup tests, rebuilt assets, and passed all 28 tests (525 assertions). Checked the image and PDF preview layout at 320, 768, and 1280 px.

## 2026-12-09 — Admin Review Accounts lists and application details

Grouped pending applications into personal employer, company, and institution verification lists. Each row shows the applicant or organization name, the Manila submission date, and a View link. The link opens the selected application’s contact details, address, private document downloads, and verification or rejection controls. New personal employer submissions record their own timestamp. Earlier personal applications display “Not recorded” when that date is unavailable.

Updated the admin routes, OrganizationReviewController, admin dashboard and review views, User, EmployerSetupController, and the employer setup and organization review feature tests. Rebuilt assets and passed all 28 tests (516 assertions), including detail access restrictions and removal after a decision. Browser checks of the list and all three detail types passed at 320, 768, and 1280 px.

## 2026-12-09 — Employer setup uses the account setup layout

Extracted the shared full-page setup layout into `resources/views/components/setup-layout.blade.php` and used it in the account and employer setup views. Employer questions now use the same progress tracker, choice rows, upload controls, navigation, and footer as account setup. Pending, approved, and declined screens also use the shared layout.

Rebuilt the frontend assets. All 28 tests passed (499 assertions). Checked the three employer questions and all three review states in the browser at 320, 768, and 1280 px with no horizontal page overflow.

## 2026-12-09 — Switch to employer and personal employer verification

Enabled Switch to employer in the Job Seeker dropdown. First-time applicants answer one question at a time. Business owners upload a permit, and all applicants upload a photo holding a valid ID. Saved steps resume from the same account. Review Accounts shows the existing name, email, phone, and address alongside the application and its private documents. Pending and declined applicants can keep using Job Seeker mode. Approved applicants can switch to employer mode on My account and switch back without repeating setup.

Updated the dashboard, My account, admin review view and controller, User, and web routes. Added EmployerSetupController, the employer setup view, an employer verification status migration, and EmployerSetupTest. Applied the migration locally and rebuilt the assets. All 28 tests passed (499 assertions), covering both upload paths, private document access, approval, rejection, and repeat switches. Checked seven rendered screens at 320, 768, and 1280 px without horizontal page overflow. Employer mode uses My account until a dedicated dashboard is added.

## 2026-12-09 — Job Seeker top-bar profile dropdown

Updated `resources/views/jobseeker/dashboard.blade.php` and `resources/css/landing.css` to open a compact account dropdown from the avatar and name. Moved Log out into the dropdown and linked Settings to My account. Switch to employer is disabled pending the employer dashboard.

Rebuilt the frontend assets. All nine Job Seeker setup and user session tests passed. Verified hover, click, keyboard access, Escape, outside-click dismissal, and dropdown fit at 320, 768, and 1280 px.

## 2026-12-09 — Job Seeker dashboard content removal

Removed the sample data and all content between the top bar and footer in `resources/views/jobseeker/dashboard.blade.php`. Home opens the dashboard. Navigation items for removed sections remain visible and disabled.

Updated `tests/Feature/JobSeekerSetupTest.php` to check the empty dashboard. All seven tests in that file passed (152 assertions). Browser checks at 320, 768, and 1280 px confirmed the footer sits at the bottom of the viewport without horizontal page overflow.

## 2026-12-09 — Review Accounts organization verification

Added the pending company and institution queue to the admin dashboard. Administrators can expand an application, inspect contact information and the submitted address, download private evidence, and verify or reject the application. Rejection requires a reason and displays it on the applicant's status page. Reviewed submissions leave the queue, and later decisions cannot overwrite them.

Updated the admin routes, OrganizationReviewController, User, PhilippineAddress, dashboard and organization status views, and SYSTEM.md. Applied the encrypted rejection reason column migration locally and rebuilt the frontend. All 25 Laravel tests passed (446 assertions), including protected downloads, restricted decisions, and applicant access after review. Browser checks of sample expanded and rejected applications passed at 320, 768, and 1280 px.

## 2026-12-09 — Admin dashboard top navigation

Replaced the card in resources/views/admin/dashboard.blade.php with a header using the landing page's typography, colors, and navigation underline. Review Post and Review Accounts open heading-only sections. Log out remains a separate action. Built the assets, passed both admin feature tests, and checked both links after signing in. The header fits at 320, 768, and 1280 px without horizontal overflow. Review workflows are pending.

## 2026-12-09 — Admin dashboard skips account setup

Updated User, SessionController, GoogleSessionController, EmailVerificationController, AccountSetupController, and SYSTEM.md so verified admins land on the dashboard after sign-in or verification. Opening or submitting setup as an admin redirects to the dashboard. Updated AdminDashboardTest and JobSeekerSetupTest to cover the admin exemption and regular account requirements. Confirmed the seeded local admin resolves to admin.dashboard. All 23 tests passed (419 assertions).

## 2026-12-09 — Local admin account seeder

Added LocalAdminSeeder to DatabaseSeeder and configured its password through the local environment and config/app.php. Seeded the verified local administrator admin@example.test. Repeat seeding preserves existing credentials. Verified authentication, the admin authorization gate, and the account setup destination against the local database. Both AdminDashboardTest cases passed (9 assertions). The administrator completes setup at first sign-in.

## 2026-12-09 — Institution verification and pending PESO review

Institution setup collects the institution name, representative name, private authorization proof, and Philippine address one step at a time. Submission records pending status and returns the applicant to a shared organization waiting page on later sign-ins. Updated AccountSetup, AccountSetupController, User, RequireAccountSetup, web routes, setup and pending views, and the organization setup tests. Applied the institution verification status migration locally.

All 23 Laravel tests passed (414 assertions), including required proof, guarded steps, successful submission, and restricted access. Sample upload and pending screens fit at 320, 768, and 1280 px. The PESO staff review interface is pending.

## 2026-12-09 — System-wide responsive layout pass

Updated resources/css/landing.css and the landing, account-layout, account, and admin dashboard Blade views. The landing sections and preview dialog use smaller phone spacing. Auth forms, company document uploads, dashboard cards and table cells, and account panels adapt to the available width. The dashboard location chip wraps above the welcome heading on phones.

Rebuilt the Vite assets. Browser checks covered five live public pages and eight sample renders of registration, verification, account, dashboard, and upload screens at 320, 390, 768, and 1280 px. All fit without horizontal page scrolling. Checked the mobile menu interaction and upload input visibility. All 22 Laravel tests passed (377 assertions).

## 2026-12-09 — Responsive text, cards, and buttons

Updated the shared sizing in resources/css/landing.css, the landing view, and the auth-card and account-layout components. Narrow screens use smaller headings, card padding, and button spacing. Company setup progress labels wrap, and the mobile landing menu scrolls on short screens. Added responsive layout guidance to AGENTS.md for future changes.

Built the Vite assets and passed all 22 Laravel tests (377 assertions). Browser checks at 320, 390, 768, and 1280 px found no page-level horizontal overflow on the landing, registration, or login pages, or on sample renders of company address setup, the PESO waiting page, My Account, and the Job Seeker dashboard.

## 2026-12-09 — Company setup address dropdowns

Updated AccountSetup, AccountSetupController, and the setup Blade view to collect the business address using the shared Philippine location dataset. Each selection narrows the next dropdown. Independent cities lead directly to barangay selection. Street, sitio, or purok is optional. Company drafts with a previously typed address resume at region selection.

Updated CompanySetupTest to cover both address paths, draft resumption, dependent-field validation, and submission for PESO review. All 22 Laravel tests passed with 377 assertions.

## 2026-12-09 — Reset local registered accounts for fresh setup

Removed both registered users from the local application database and cleared associated database sessions and password reset tokens. Verified zero remaining users and confirmed both former emails pass the registration email validator.

## 2026-12-09 — Company account setup and pending PESO verification

The shared email and Google registration flow now leads company applicants through a resumable application. The setup wizard collects business and representative details, contact number, authorization proof, business permit, SEC or DTI registration, and BIR registration. Submission records pending status and directs the applicant to the waiting page on subsequent sign-ins. Existing company accounts must also complete this application.

Updated AccountSetup, AccountSetupController, User, RequireAccountSetup, web routes, and the setup view. Added the company status migration, private-storage Apache protection, pending view, and CompanySetupTest. Applied the migration locally and ran the Laravel suite: 21 tests passed with 353 assertions, including upload validation, required documents, pending-account access restrictions, and legacy setup. The PESO staff review and decision interface is pending.

## 2026-12-07 — Text-only Job Seeker dashboard branding

Removed the decorative grid icon and subtitle from the dashboard header so it displays only “EKSPERTO,” consistent with the approved branding direction. Updated the [dashboard view](resources/views/jobseeker/dashboard.blade.php) and [dashboard styles](resources/css/landing.css). No other dashboard content was changed.

## 2026-12-07 — Full Job Seeker dashboard preview

Expanded the protected Job Seeker dashboard into a full-width, no-sidebar static preview matching the supplied Stitch reference. Added the complete top navigation, personalized hero heading using the signed-in user's name, sample metrics and recommendations, sector list, applications tracker, technician profile, completed projects, and protections panel. Clearly labeled illustrative content as sample data; dashboard modules remain non-functional pending their approved implementation scope. Updated [dashboard view](resources/views/jobseeker/dashboard.blade.php), [dashboard styles](resources/css/landing.css), and [Job Seeker feature tests](tests/Feature/JobSeekerSetupTest.php). `npm run build` passed; all 19 Laravel tests passed (296 assertions).

## 2026-12-07 — Static Job Seeker dashboard and setup redirect

Added a protected, no-sidebar Job Seeker dashboard using the full-width topbar direction, an honest empty state for unavailable job matching, and an account overview. Completed Job Seeker setup and subsequent login now route to the dashboard; other account types retain their existing destinations. Added route authorization and feature coverage. The production build passed, all 19 Laravel tests (293 assertions) passed, and the dashboard layout was browser-checked on desktop and mobile widths.

## 2026-12-07 — Larger Account option icons

Added a setup option class for account type and mode choices, then enlarged only those option icons on screens wider than 48rem. Small-screen, address, and personal-detail icons remain unchanged. Updated the [setup view](resources/views/auth/setup.blade.php) and [styles](resources/css/landing.css). The production build and all five setup tests (153 assertions) passed. Browser-checked icon sizes at desktop and mobile widths.

## 2026-12-07 — Account setup navigation and legal footer

Moved Back and Next controls to the bottom of the main setup area, with clear space above the footer. Added the shared Terms of Use and Privacy Policy links, Help Center, and copyright to the footer, and lowered the progress indicator. Updated the [setup view](resources/views/auth/setup.blade.php) and [styles](resources/css/landing.css). The production build and all 17 Laravel tests (280 assertions) passed. Browser-checked the longest setup step at 1366×768, 1366×720, and 1280×720; it fits without scrolling.

## 2026-12-07 — Account setup open-layout redesign

Replaced the panel and choice cards in the [setup view](resources/views/auth/setup.blade.php) with a compact horizontal progress bar, open form layout, and divider-based choices. Updated the [setup styles](resources/css/landing.css) to reduce vertical spacing on laptop-height screens while retaining responsive mobile layout. The production build and all 17 Laravel tests (280 assertions) passed. Browser-checked the longest, 10-option step at 1366×768, 1366×720, and 1280×720; the page fit each viewport without scrolling. Mobile remains scrollable as needed.

## 2026-12-07 — Account setup visual redesign

Redesigned the [account setup screen](resources/views/auth/setup.blade.php) with a two-panel layout, section progress, step and option icons, clearer helper text, and styled choice cards and address dropdowns. Updated [setup styles](resources/css/landing.css) using the existing EKSPERTO palette and Material Symbols. Preserved the one-question-at-a-time flow, form names, validation, and navigation. The production asset build and all 17 Laravel tests (280 assertions) passed. Browser visual review was blocked by the local page redirecting to login.

## 2026-12-07 — Account setup Back and Next buttons

Updated the [setup navigation](resources/views/auth/setup.blade.php) and its [styles](resources/css/landing.css). Back is a quiet text action. Next uses the EKSPERTO navy primary treatment, a cyan directional icon, and a check mark on the final step. Both controls have 48 px targets and respect reduced motion. Checked visibility and spacing at 360×740 and 1366×768. The production build and all 17 tests passed.

## 2026-12-07 — Account setup section navigation and EKSPERTO theme

Updated the [setup page](resources/views/auth/setup.blade.php) with labeled progress segments and inline radio choices. The [setup sections](app/Support/AccountSetup.php) follow the user's path and advance within each section. The [styles](resources/css/landing.css) use the existing navy, teal, and pale-blue tokens for headings, controls, and selection. Address fields retain dropdowns. Verified selection, footer placement, viewport fit, and the navy Next button on a rendered mode question at 360×740 and 1366×768. The production build and all 17 tests passed.

## 2026-12-07 — Full-page account setup and progress indicator

Redesigned the [setup view](resources/views/auth/setup.blade.php) with one question on an open page, an animated progress line above it, and Back and Next controls in the bottom navigation. The [setup controller](app/Http/Controllers/AccountSetupController.php) supplies the step count for the current branch. The [setup styles](resources/css/landing.css) respect reduced-motion preferences. Verified the rendered first step at 390×844 and 1366×768, including footer placement and the Next button's form association. Production build and all 17 tests passed.

## 2026-12-07 — Require unfinished account setup for existing users

Applied the [completion migration](database/migrations/2026_12_07_000002_track_account_setup_completion.php) locally. Accounts that finished the previous step-by-step flow retain completion. Legacy accounts with only the original registration or basic setup now resume the applicable questions. Updated [login routing](app/Models/User.php), [setup](app/Http/Controllers/AccountSetupController.php), verification redirects, and protected routes to enforce completion for all account types, including administrators. All 17 tests passed (280 assertions), including existing accounts, partial setup, direct dashboard access, and completion redirects.

## 2026-12-07 — Step-by-step Job Seeker account setup

Replaced the combined setup form with [one question per page](resources/views/auth/setup.blade.php). The [setup controller](app/Http/Controllers/AccountSetupController.php) validates each answer, saves encrypted progress, supports Back and resume, and grants account access after the last applicable question. Personal users select a mode. Job Seekers complete the [extended question sequence](app/Support/AccountSetup.php) in [the specification](system.md). Previously completed accounts retain access.

Bundled the [2026 Q2 PSGC dataset](https://github.com/Tenasia/ph-psgc/tree/2026-Q2) for nationwide offline dropdowns through barangay. Street, sitio, or purok is optional text. Legal working age is self-declared. Age and the 60+ age group are calculated from DOB. Conditional disability types and causes follow the [Philippine Registry for Persons with Disabilities form](https://www.cityofimus.gov.ph/docs/Downloadable%20Forms/PDAO/PDAO_FORM_12_04_2024.pdf).

Applied the local migration, verified dataset coverage across 18 regions and 42,010 barangays, built production assets, and passed 15 Laravel tests (247 assertions). Coverage includes verification, registration without phone collection, out-of-order requests, resume, address parent validation, the 60th birthday boundary, and disability categories.

## 2026-12-07 — Google sign-in client configured

Configured the OAuth client in the local `.env` and cleared Laravel’s configuration cache. Verified that `/auth/google` redirects to Google with the configured client ID, XAMPP callback URI, and OAuth state. All three Google feature tests passed. Completing live sign-in requires the account holder to continue in the browser.

## 2026-12-07 — Google sign-in callback configuration

Set the local XAMPP callback URI and prepared the OAuth client entries in `.env`. All three Google sign-in feature tests passed using a simulated provider. Live sign-in requires the Google-issued web client ID and secret and a matching authorized redirect URI.

## 2026-12-07 — Gmail SMTP sender change

Updated the sender and SMTP credentials in the local `.env` and set the outgoing display name to `ekspertoApp`. Cleared Laravel’s configuration cache and verified the loaded sender settings and credential presence. Inbox delivery is unverified.

## 2026-12-07 — Gmail SMTP verification mail

Configured the sender in the local `.env`, cleared the configuration cache, and verified Laravel loads Gmail SMTP on port 465. Live delivery remains pending until the sender's Google App Password is entered locally.

## 2026-12-07 — Email-first registration and account setup

Split email registration in [RegistrationController](app/Http/Controllers/RegistrationController.php) and the registration views into an email step and a password, confirmation, and consent step. After email verification, [account setup](resources/views/auth/setup.blade.php) collects account type, full name, and mobile number. Updated the [routes](routes/web.php) to enforce setup for access to My account and aligned the [specification](system.md) with the new flow. Google registration retains its existing password-free sign-in and consent flow.

All 12 Laravel tests passed (122 assertions), including registration, verification, setup validation and access restrictions, Google sign-in, and existing account access.

## 2026-12-07 — system.md System Overview

Replaced section 1 of [system.md](system.md) with the approved overview of on-demand work, regular employment, matching, portfolios, and hiring. Verified the supplied wording and preserved all content outside section 1.

## 2026-12-07 — AGENTS.md system context and development scope

Added the seven requested rules to [AGENTS.md](AGENTS.md). Checked the referenced filenames against the project root. The specification is named `system.md`, and the existing design guide is `DESIGN.md`. The requested `DESIGN_SYSTEM.md` reference remains unresolved.

## 2026-12-07 — EKSPERTO System Specification

Added the supplied specification to [system.md](system.md). Verified that its SHA-256 hash matches the original attachment.

## 2026-12-03 — Google sign-in button icon

Restored the multicolor Google G in the [shared Google button](resources/views/components/google-button.blade.php) and updated the [design guidance](DESIGN.md). Verified the icon is visible and the link is named “Continue with Google” on both login and registration.

## 2026-12-03 — Landing page top navigation spacing

Increased the gap between the [landing page navigation links](resources/views/landing.blade.php) to 32 px on desktop and 48 px from 1280 px wide. Verified spacing and header fit at 1024 px and 1280 px, and checked the mobile breakpoint at 390 px. The production build passed.

## 2026-12-03 — Text-only EKSPERTO branding

Removed graphic logos from the landing header and footer, account and authentication headers, and Google sign-in button. Set the local and example application name to EKSPERTO so Laravel notification emails use a text header. Updated the [design guidance](DESIGN.md). All 10 tests passed.

## 2026-12-03 — Login field padding

Restored the original [login layout](resources/views/auth/login.blade.php), including its introductory text, form spacing, and Google sign-in divider. Reduced vertical input padding from 10 px to 6 px in the [login styles](resources/css/landing.css). The production build and both session tests passed.

## 2026-12-03 — Compact login page

Applied the shared single-column registration spacing to the [login form](resources/views/auth/login.blade.php). Verified 36 px desktop fields, 32 px mobile fields, password visibility, and a scroll-free layout at 1366×768 and 320×568. The production build and both session tests passed.

## 2026-12-03 — Single-column registration restored

Stacked registration fields and sign-up actions in one column at all widths using the [registration styles](resources/css/landing.css). Verified the layout at 320 px and 1366 px. The production build passed.

## 2026-12-03 — Registration field padding and sign-up actions

Tightened the [registration card and field padding](resources/css/landing.css) and grouped the [Create Account and Google actions](resources/views/auth/register.blade.php) into one row. Verified 36 px fields on desktop and 32 px on phones, working password visibility, and a scroll-free default form at 1366×768, 390×844, and 320×568. The production build and six registration tests passed.

## 2026-12-03 — Compact registration layout

Removed the three account-type descriptions and arranged the [registration fields](resources/views/auth/register.blade.php) in two columns. The [responsive styles](resources/css/landing.css) reduce spacing and type size on smaller screens. Checked the default form at 1366×768, 390×844, 375×667, and 320×568. The production build and six registration feature tests passed.

## 2026-12-03 — Stitch login and registration, Google OAuth, and email verification

Rebuilt the login and registration pages from the EKSPERTO Stitch screens. Added personal, company, and institution registration, six-digit email codes with expiry and resend throttling, password recovery, and verified account access. Google sign-in uses Laravel Socialite and a stable provider ID. Existing password users can explicitly connect Google from their verified account. The local XAMPP base URL and database migration are configured.

Verified desktop and mobile forms, password visibility, and the missing-credentials message. Feature tests cover registration, expired codes, resend throttling, verification, simulated Google callbacks, account linking, sessions, and password reset. Updated affected Laravel and Symfony dependencies. Composer reported no remaining advisories. Live Google sign-in and inbox delivery require provider credentials. Approved policy URLs are also pending. See the [setup instructions](README.md#eksperto-authentication-setup), [auth routes](routes/web.php), and [registration tests](tests/Feature/RegistrationTest.php).

## 2026-12-03 — Code comments and secure coding rules

Added the seven code comment guidelines and a standing secure coding rule to [AGENTS.md](AGENTS.md). The security guidance covers validation, authorization, query and output handling, CSRF, credentials, sessions, and access-control verification.

## 2026-12-03 — Progress log and project instructions

Added this log, linked it from the README, and documented the update convention in [AGENTS.md](AGENTS.md).

## 2026-12-03 — User login, account, and logout routes

Connected the landing page’s login links to the email and password form. Guests use `GET /login` and `POST /login`. Signed-in users can view `GET /account` and end their session with `POST /logout`. Registration and role-specific dashboards are pending.

The production build passed. Four tests passed with 23 assertions, and the local login page returned HTTP 200. See the [routes](routes/web.php), [session controller](app/Http/Controllers/SessionController.php), [login view](resources/views/auth/login.blade.php), and [session tests](tests/Feature/UserSessionTest.php).

## 2026-12-03 — Scroll fade, hover effects, and navigation

Revised the initial section-wide fade to reveal individual cards and FAQ items over 600 ms. Added hover shadows, navigation underlines, a selected-link indicator, and a mobile menu fade. Verified the scroll fade at 390 px and 1280 px and checked reduced-motion behavior during implementation. See the [landing styles](resources/css/landing.css) and [landing interactions](resources/js/landing.js).

## 2026-12-03 — Official Stitch landing page

Implemented the EKSPERTO landing page at `GET /` using the Stitch design and its hero artwork. Added mobile navigation, sample job filters, industry links, and FAQ controls. The production build and both tests present at the time passed. Job listings are illustrative. See the [landing view](resources/views/landing.blade.php) and [artwork](public/images/landing/hero.svg).
