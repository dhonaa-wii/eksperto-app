
# EKSPERTO System Specification

## 1. System Overview

EKSPERTO is a web-based on-demand employment and skilled-service platform designed to connect job seekers and skilled workers with individuals, companies, and institutions requiring their services.

The system primarily focuses on immediate, short-term, temporary, and project-based work opportunities while also supporting regular employment.

EKSPERTO aims to simplify the process of finding qualified workers and relevant work opportunities through skill-based matching, location-based recommendations, professional portfolios, and structured hiring processes.

The system will be developed incrementally. This document will be updated as additional modules and requirements are finalized.

## 2. Current Development Scope

The current development phase focuses on establishing the system foundation, public landing page, authentication, account setup, and access control.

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

In Review Accounts, administrators can inspect submitted company and institution details and supporting documents. They can verify an application or reject it with a required reason. Rejected applicants see the reason on their verification status page.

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

## 9. Development Guidelines

- Follow AGENTS.md for development instructions.
- Follow DESIGN_SYSTEM.md for visual specifications.
- Update PROGRESS.md after every project change.
- Inspect existing implementations before modifying them.
- Reuse existing components where applicable.
- Do not implement unapproved functionalities.
- Do not assume that planned functionalities already exist.
- Request clarification when requirements are incomplete or conflicting.

## 10. Pending Decisions

The following requirements must be finalized before their corresponding implementation:

- Authentication implementation approach.
- Account verification method.
- Password requirements.
- Database structure and relationships.
- Account setup fields and validation rules.
- Role and permission structure.
- Dashboard content and functionalities.

## 11. Development Boundaries

The following modules are outside the current development scope:

- Professional profiles and portfolios
- Job posting
- Job searching
- Job applications
- Recruitment and hiring
- Interview scheduling
- Job orders
- Completed projects
- Ratings and reviews
- Recommendation system
- Administration beyond the company and institution application review described above

These modules will be documented and implemented in succeeding development phases.

Do not create speculative database tables, routes, controllers, services, or interfaces for these modules without explicit approval.
