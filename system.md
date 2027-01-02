
# EKSPERTO System Specification

## 1. System Overview

EKSPERTO is a web-based on-demand employment and skilled-service platform designed to connect job seekers and skilled workers with individuals, companies, and institutions requiring their services.

The system primarily focuses on immediate, short-term, temporary, and project-based work opportunities while also supporting regular employment.

EKSPERTO aims to simplify the process of finding qualified workers and relevant work opportunities through skill-based matching, location-based recommendations, professional portfolios, and structured hiring processes.

The system will be developed incrementally. This document will be updated as additional modules and requirements are finalized.

## 2. Current Development Scope

The current development phase focuses on establishing the system foundation, public landing page, authentication, account setup, access control, employer job posts (section 9), and Find Jobs for job seekers (section 10).

Only approved functionalities within this phase should be implemented.

## 3. Account Types

The system supports three account types:

### Personal

An account intended for individuals.

A personal account supports two operating modes:

- Job Seeker
- Employer

Users can switch between these modes without creating another account.

### Company

An account intended for businesses and companies seeking workers or employees.

### Institution

An account intended for institutions and organizations seeking workers or employees.

Company and Institution accounts do not support Job Seeker mode.

## 4. Landing Page

The landing page serves as the public introduction to EKSPERTO.

### Functional Requirements

- Introduce the system and its purpose.
- Present the benefits of using EKSPERTO.
- Explain how the platform works.
- Present supported employment and service categories.
- Provide access to login and registration.
- Present illustrative employment opportunities.
- Provide access to publicly visible completed projects when the corresponding module becomes available.
- Provide general system information and assistance.

### Guest Restrictions

- Guests cannot access actual job listings.
- Guests cannot submit job applications.
- Guests cannot post jobs.
- Guests cannot access protected user information.
- Illustrative job listings must not be presented as actual employment opportunities.

## 5. Authentication

### Registration

All account types use the same email registration flow.

1. Enter an email address and select Continue.
2. Create and confirm a password, accept the Terms and Privacy Policy, and submit the registration.

### Registration Rules

- Validate all submitted information on the server.
- Prevent duplicate email registrations.
- Require a valid email address.
- Require password confirmation.
- Store passwords using Laravel's password hashing mechanism.
- Require acceptance of the Terms and Privacy Policy.
- Require account verification before proceeding to account setup.

### Login

Required fields:

- Email Address
- Password

Login must not require users to select their account type or operating mode.

The system determines the appropriate destination based on the authenticated account.

### Account Verification

- Verify account ownership before allowing access to protected system functionalities.
- Provide an option to resend the verification request.
- Apply expiration and rate-limiting controls.
- Prevent unauthorized verification attempts.

The exact verification method must be finalized before implementation.

### Password Recovery

- Allow users to request a password reset.
- Verify account ownership through a secure recovery mechanism.
- Allow users to create and confirm a new password.
- Prevent expired or previously used reset credentials from being reused.

### Logout

- Terminate the authenticated session securely.
- Invalidate the session.
- Redirect the user to an appropriate public page.

## 6. Initial Account Setup

Start setup after account creation and email verification. Present one question at a time with a Next action and a brief transition that respects reduced-motion preferences. Collect the phone number during setup. Begin with account type (Personal, Company, or Institution). Personal accounts then choose Job Seeker or Employer. The current implementation focus is the Job Seeker path.

### Personal Account

For Job Seekers, collect the following in order:

1. Full name.
2. Sex and then date of birth, each on its own screen. Derive age and the senior age group (60+) from the date.
3. Philippine address using nationwide region, province or independent city, city or municipality where applicable, and barangay dropdowns. Allow optional typed street, sitio, or purok.
4. Contact number, followed by nationality. Use the account's registered email automatically.
5. Self-declaration of legal working age.
6. Disability status. Ask for the applicable Philippine Registry for Persons with Disabilities categories and cause when the answer is yes.
7. Employment status and educational attainment.
8. Preferred job from a starter dropdown, preferred work location (nearby or anywhere), and availability.
9. Optional skills, optional work experience, and optional private certificate uploads, each on its own screen.

Available modes:

- Job Seeker
- Employer

### Company Account

- Collect company information.
- Collect company location and contact information.
- Collect authorized representative information.

### Institution Account

- Collect institution information.
- Collect institution location and contact information.
- Collect authorized representative information.

The exact fields, validation rules, and setup interfaces must be finalized before implementation.

Account ownership verification and organization legitimacy verification are separate processes.

### Employer Application Review

Approved on 2026-12-28. This applies to company, institution, and personal employer applications.

- In Pending review, administrators compare the submitted details with the documents and mark each required document as verified or needs changes. They can change these marks until they submit a decision. The details have no choices of their own. A document that needs changes must have at least one reason selected from a list. The Others reason must be typed. A missing document cannot be verified.
- An application has one decision:
  - Verify: allowed only when every document is verified.
  - Return for changes: allowed only when every document is checked and at least one needs changes. The applicant edits the same application and resubmits it. Only the parts that need changes can be edited; the verified parts are locked. When the reason is a name or address that does not match a document, the applicant can correct that detail, upload a new document, or both. An application with no changes cannot be resubmitted.
  - Reject: for fake or fraudulent documents, using the reasons selected for the documents. At least one is required, and nothing is typed in the decision card. It is final. The applicant cannot edit or resubmit.
- After a resubmission, administrators see the last reasons on each changed part. Verified documents stay verified unless the applicant changed a detail that is compared with them. Those documents must be checked again, but they stay locked for the applicant: a representative or applicant name affects the authorization or ID photo, a company or business name affects the business documents and the authorization, and a company or business address affects the business documents.
- Applicants can track their application: its status, the status and reasons of each part, and the dates of each step. They see the same information in the same order as administrators, including their submitted documents. They do not see which administrator reviewed it. Administrators do.
- Name changes of verified employers keep their own review: approve, or reject with a reason, which leaves the current names in place.

## 7. Access Control

The system must enforce server-side authentication and authorization.

### Guest

- Access public pages.
- Register an account.
- Log in.
- Recover a password.

### Personal Account

- Access authorized personal account functionalities.
- Operate in Job Seeker or Employer mode.
- Switch between supported operating modes.

### Company Account

- Access authorized company functionalities.
- Operate as an employer.

### Institution Account

- Access authorized institution functionalities.
- Operate as an employer.

### Access Control Rules

- Unauthenticated users must not access protected routes.
- Unverified accounts must complete account verification.
- Verified administrators go directly to the admin dashboard and skip account setup.
- All other accounts, including previously registered accounts, must complete setup before accessing their designated dashboard. Resume unfinished setup after verification and record completion when the last applicable question is submitted.
- Users must not access functionalities outside their authorized account type or operating mode.
- Company and Institution accounts must complete the required organization verification before posting jobs.
- Applicants whose employer application is pending, returned, or rejected can open only their own application page. Personal accounts in Job Seeker mode keep their Job Seeker access.
- Interface restrictions must not replace server-side authorization.

## 8. Account Access Flow

Registration:

Registration
-> Account Verification
-> Account Setup
-> Designated Dashboard

Login:

Login
-> Check Account Verification
-> Check Account Setup
-> Designated Dashboard

Incomplete verification or account setup must redirect the user to the corresponding required step.

## 9. Employer Job Posts

Approved on 2026-12-27. Verified employers (Employer mode, or a verified company or institution) can create, edit, list, and close their own job posts, stored in `service_requests`.

- A post has a title, one industry, one or more tasks from that industry (with typed text when "Others" is chosen), an optional description and up to 8 skills, the experience needed, an optional photo, on-site or online work, a Philippine address for on-site work, a start date and time in Philippine time, a duration in hours or days, the number of workers, a pay type (fixed, daily, or hourly) with the pay for each worker, who provides tools and materials, and whether meals or transportation are provided.
- A new post starts with the industry from the employer's account, when there is one. The employer can choose any other industry for the job. For example, a retail company can post a job for a plumber. This does not change the account's industry.
- Requested on 2026-12-29: an on-site post can have an optional map pin. The employer adds it with the device's current location (GPS), or by selecting a point on the map, then can move or remove it. The address is still required, but the street and landmark are optional when the post has a pin.
- Requested on 2026-12-30: the address of a new post starts from the employer's profile. When the pin is in a different barangay, a dialog shows the pin's address and asks the employer to confirm it. Confirming replaces the address in that job only and clears the street. Canceling keeps the earlier address and pin. The profile address never changes.
- Industries, tasks, and skills are stored in their own tables. Online work is allowed only when every chosen task allows it.
- A post can be saved as a draft while it is being made, with only its title required, and finished later from Drafts. New posts and drafts are also saved as a draft automatically once the post has a title and the employer has changed something. Each post has one draft, which auto save and "Save as draft" both update. Changes to a published post are never saved automatically. A draft is not published until it passes every check. Only the owner can see, edit, publish, or delete their drafts. A published post cannot go back to being a draft.
- Only the owner can edit or close a post. A closed post cannot be edited. "Post another job" starts a new post that copies the place and schedule only; its industry starts from the account, as in any new post.
- Requested on 2026-12-30: an open post expires at its start date and time. Job seekers no longer see it in Find Jobs or on the employer's profile. The employer sees it as Expired and can set a new date. Once a later date is saved, the same post is public again.
- Requested on 2026-12-30: the employer gets a notification in the header bell for each expired post. Selecting it marks it as read and opens the post, where the employer can set a new date. No email is sent.
- The EKSPERTO recommended price is shown as not yet available.

Not part of this module: the recommender and recommended price, applying, applicants, job orders, and ratings.

## 10. Find Jobs

Approved on 2026-12-27. Accounts in Job Seeker mode can view posted jobs on one page, Find Jobs. The public landing page does not show them yet.

- The page opens on Recommended. The job seeker can switch to all jobs or filter by any industry.
- Recommended lists jobs in the job seeker's preferred industry. Jobs with their preferred tasks come first. When they prefer nearby work, jobs in their city come next, then jobs in their province and online jobs, then the rest. Within each group, the earliest start comes first.
- Only open jobs that have not started are listed. Drafts, closed jobs, and the account's own posts are not.
- The street address is not shown to job seekers.
- Requested on 2026-12-29: Job details of an on-site job shows a map, and selecting the location on the job card opens it. The map shows the outline of the barangay when there is no pin.
- Requested on 2026-12-30: when the job has a pin, the map shows job seekers its exact location instead of a circle. The street address is still not shown.
- Approved on 2026-12-29: job seekers can bookmark a listed job, remove the bookmark, and filter the list to their bookmarked jobs. Bookmarks are private to the account. A bookmarked job leaves the list when it closes or starts.

Not part of this module: applying and keyword search.

### Employer Profile Pages

Approved on 2026-12-28. Signed-in administrators and accounts in Job Seeker mode can view the profile of any verified employer: a personal employer, company, or institution. They cannot change anything. Administrators can also view the profile of an employer whose application is under review.

- The page shows the employer's details, its verification, and its posted jobs, newest first, including closed jobs. Drafts are never shown. Expired jobs are shown only to their employer and to administrators.
- Each posted job shows its image and main details, with a View button that opens the full job page. Applying will be added to that page later.
- The employer's street address, documents, and private review notes are not shown to visitors.
- Job seekers open a profile from the employer's name in Find Jobs. Administrators open it in a new browser tab with View profile on the Verified page. The application review page has no View profile link, because employers cannot open their profile until they are verified. Both account lists are under Employer accounts in the admin top bar: Pending review lists new applications, resubmissions, and name change requests; Verified lists verified employers.
- The employer sees the same page with its own editing controls.

## 11. Development Guidelines

- Follow AGENTS.md for development instructions.
- Follow DESIGN_SYSTEM.md for visual specifications.
- Update PROGRESS.md after every project change.
- Inspect existing implementations before modifying them.
- Reuse existing components where applicable.
- Do not implement unapproved functionalities.
- Do not assume that planned functionalities already exist.
- Request clarification when requirements are incomplete or conflicting.

## 12. Pending Decisions

The following requirements must be finalized before their corresponding implementation:

- Authentication implementation approach.
- Account verification method.
- Password requirements.
- Database structure and relationships.
- Account setup fields and validation rules.
- Role and permission structure.
- Dashboard content and functionalities.

## 13. Development Boundaries

The following modules are outside the current development scope:

- Professional profiles and portfolios
- Job applications
- Recruitment and hiring
- Interview scheduling
- Job orders
- Completed projects
- Ratings and reviews
- Recommendation system beyond the preference matching in section 10
- Administration beyond the employer application review described in section 6

These modules will be documented and implemented in succeeding development phases.

### Planned: Applicants of an Expired Job

Requested on 2026-12-30, to be built with the Job Applications module. Nothing here is implemented yet.

- Applications stay with the post when it expires, and the employer can still review them.
- **Ask an applicant directly:** the employer can ask an earlier applicant if they are available on a new date, without updating the post.
- **Update the post:** when the employer saves a new date, earlier applicants get a notification and can open the updated post from it or from their View Applications page.
- In both cases the applicant does not apply again. They choose Accept new date or Cancel application.

To decide before building:

- Whether the employer can hire an applicant who has not answered yet, and how long an answer is awaited.
- Whether a date agreed with one applicant applies only to that applicant while the post stays expired.
- What happens to applicants when something other than the date changes, such as the pay or the place.
- Whether applicants can cancel at any time, or only until they are hired.

Do not create speculative database tables, routes, controllers, services, or interfaces for these modules without explicit approval.
