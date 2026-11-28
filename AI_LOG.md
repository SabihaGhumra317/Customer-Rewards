align="center">🤖 AI Interaction & Correction Log</h1><h3 align="center">BoxRewards — Customer Loyalty Rewards Management System</h3><p align="center"><strong>MCA Assignment 2 · HTML · CSS · PHP · MySQL · WAMP Server</strong></p><p align="center">
  <a href="https://github.com/SabihaGhumra317/Customer-Rewards">Project Repository</a> ·
  <a href="README.md">README</a> ·
  <a href="ASSUMPTIONS.md">Assumptions</a> ·
  <a href="ARCHITECTURE.md">Architecture</a>
</p>📋 1. Purpose of This Log
This file documents how AI was used, the decisions made by the developer, and where the AI's outputs or instructions needed correction during the BoxRewards project. The assignment requires 5–10 key AI interactions and at least 2 real correction cases.
Evidence policy: The prompts below are faithful summaries of conversations, not verbatim transcripts. Screenshots link to project interfaces, but a screenshot alone does not prove that a bug was tested or corrected. No unverified test results, commit hashes, or deployment claims are presented as fact. Add your actual commit links and testing dates before submission.

🔗 Quick Links
- GitHub repository: Customer-Rewards
- Screenshot folder: Open ScreenShots on GitHub
- GitHub commit history: View commits
🧠 2. Key AI Interactions (8)
No.	Request to AI (summarized)	What AI helped with	Developer decision / outcome
01	Explain Assignment 2 and its requirements.	Explained purchase proof, reusable-code fraud prevention, administrator oversight and required files.	Chose a product-code-based loyalty system.
02	Use HTML, CSS, PHP, MySQL and WAMP instead of React and Node.js.	Updated suggested stack, local hosting and directory structure.	Kept a beginner-friendly Core PHP application.
03	Create the full project in one ZIP, including SQL and documentation.	Produced application files, customer/admin modules and SQL import.	Used the generated project as a base for local development.
04	Configure the initial Admin account.	Proposed an initial setup page and password-hashing approach.	Admin user name set as sabiha; credentials are entered locally rather than published.
05	Admin dashboard is not visible after login.	Clarified initial Admin setup, logging out from a customer session and role-based redirection.	Corrected the onboarding instructions for Admin access.
06	There is no physical product; how can I test claiming rewards?	Explained the difference between a product SKU and a single-use code; described Admin code generation.	Adopted demo product codes generated in the Admin panel.
07	Remove the unwanted assignment label from the website footer.	Located shared footer and revised the generated site copy.	Updated the shared footer rather than editing each page separately.
08	Improve GitHub documentation and show screenshots in README Preview.	Added Markdown image embeds, full GitHub screenshot links and a gallery layout.	Documentation now includes a screenshot gallery; exact filenames still need checking against GitHub.


📍 Interaction 01 — Understand the Problem
My request: “Explain the Customer Loyalty Rewards System assignment.”

AI's response: Explained the factory scenario, unique codes, preventing reuse, Admin monitoring and mandatory repository documents.

My decision: Use hidden single-use codes as a simplified way for customers to demonstrate product purchase.

Related evidence — Welcome Page

🔗 Open full-resolution Welcome Page
📍 Interaction 02 — Choose the Technology Stack
My request: “I don't want React, Node.js or Tailwind; I want simple HTML, CSS, PHP, MySQL and WAMP.”

AI's response: Reworked the technical plan for a WAMP-hosted, Core PHP solution.

My decision: Use HTML5, CSS3, PHP, MySQL, PHP Sessions, PDO and WAMP Server, without a JavaScript framework.

Evidence: [`ARCHITECTURE.md`](ARCHITECTURE.md) and project source.
📍 Interaction 03 — Build a Downloadable Project
My request: “Give me the entire project together as a ZIP, including database and all files.”

AI's response: Produced a ZIP containing PHP source code, the SQL file, and documentation.

My decision: Set up the local project under WAMP and use the database import as the starting point.

Related evidence — Customer Dashboard

🔗 Open full-resolution Customer Dashboard
📍 Interaction 04 — Admin Account Configuration
My request: “Set the admin username to sabiha and configure an admin password.”

AI's response: Recommended a one-time Admin setup and password_hash() / password_verify() rather than plaintext storage.

My decision: Keep Admin creation separate from public customer registration. Do not include the Admin password in GitHub.

Evidence: [`setup/create_admin.php`](setup/create_admin.php)
📍 Interaction 05 — Admin Login Guidance Needed Correction
My feedback: “I can only see the customer dashboard. I can't reach Admin login/dashboard.”

What AI initially missed: The instructions did not make the first-time Admin creation and switching out of an existing customer session clear enough.

AI correction: Explained /setup/create_admin.php, customer logout and Admin login; successful Admin login should direct to /admin/dashboard.php.

Related evidence — Admin Dashboard

🔗 Open full-resolution Admin Dashboard
📍 Interaction 06 — Test the Reward Claim Without Physical Products
My feedback: “What code can I enter to get reward points if I don't have a product?”

AI's response: Clarified that example SKUs such as BOX100 are not redeemable claim codes. An Admin must generate unique codes for a product, then a customer uses one code once.

My decision: Use generated demo codes for testing the loyalty workflow; do not represent them as real purchases.

Related evidence — Generate Codes and Claim Page

🔗 Open full-resolution Generate Codes

🔗 Open full-resolution Claim Page
📍 Interaction 07 — Remove Unwanted Footer Text
My feedback: “Remove the ‘MCA Assignment 2’ text from the footer on all pages.”

What AI had done: Included an academic assignment label in shared website footer copy, even though it was unwanted in the customer-facing interface.

AI correction: Revised the shared footer output and supplied an updated project ZIP.

My decision: Keep the academic label in GitHub documentation, not in the website footer.

Evidence: [`includes/footer.php`](includes/footer.php). A before/after footer screenshot can be added once available.
📍 Interaction 08 — Make GitHub Screenshots Visible in Preview
My feedback: “In the README Code tab, I want image URLs; in Preview, I want the actual pictures, not text links.”

AI's response: Reworked README screenshot entries with ![description](full-image-URL) followed by an optional full-resolution link.

My decision: Organize screenshots into Customer Experience and Admin Experience and use full GitHub image URLs for editable Markdown.

Evidence: [`README.md`](README.md) and the ScreenShots folder.
🛠️ 3. AI Correction Case 1 — Admin Dashboard Discoverability
Field	Details
Issue type	Incomplete AI setup/login guidance
AI issue	First-run Admin account creation and separate Admin login were not sufficiently explained.
How I detected it	I could log in as a customer, but could not find or access the Admin dashboard.
How it was corrected	AI explained the local one-time Admin setup page, customer logout and Admin-role login flow.
Files / pages to inspect	setup/create_admin.php, login.php, admin/dashboard.php
Verification	Admin dashboard screenshot is available as project evidence; add a date and direct login test result before claiming successful end-to-end verification.
Commit link	Add actual commit URL if a code change was committed; otherwise mark as guidance-only correction.


Admin Dashboard evidence

🔗 Open Admin Dashboard screenshot

Lesson learned: When AI creates separate roles, it must document how to create and use the first administrator account.
🛠️ 4. AI Correction Case 2 — Unwanted Text in Footer
Field	Details
Issue type	Incorrect / unwanted AI-generated UI content
AI issue	The shared footer included “MCA Assignment 2,” which was not wanted on the website.
How I detected it	The label appeared in the site's footer during review.
How it was corrected	The footer text was changed in the shared footer component and an updated ZIP was provided.
File to inspect	includes/footer.php
Verification	Check both Admin and Customer pages on WAMP and attach an actual screenshot or diff.
Commit link	Add actual Git commit URL if available.


Lesson learned: AI-generated text should be checked against business requirements; shared templates help fix one issue across many pages.
These two correction cases concern AI guidance and UI copy, not a confirmed PHP business-logic bug. If the assignment assessor expects two code defects, replace or supplement these with two genuine bugs discovered during your own testing and show their actual fixes.

📸 5. Functional Screenshot Evidence
Screenshots below illustrate the intended feature flow. They are not substitutes for an executed test report.
01. Product Codes — Admin

🔗 Open full-resolution Product Codes
02. Invalid or Reused Code — Customer

🔗 Open full-resolution Invalid Code
03. Reward Catalog — Customer

🔗 Open full-resolution Reward Catalog
04. Reward Requests — Admin

🔗 Open full-resolution Reward Requests
05. Fraud Monitoring — Admin

🔗 Open full-resolution Fraud Monitoring
🧪 6. Test and Verification Record
Update the Actual result, Date and Commit / screenshot columns after performing each test on your own WAMP installation. A blank result means not yet documented, not “passed.”
Test scenario	Expected result	Actual result	Date / evidence
Valid customer registration	Account created	Not recorded	—
Customer login	Customer dashboard opens	Not recorded	—
Admin login	Admin dashboard opens	Not recorded	—
Valid unused code	Points credited exactly once	Not recorded	—
Repeat same code	Second claim rejected	Not recorded	—
Invalid code	Claim rejected and attempt logged	Not recorded	—
Reward redemption	Balance updated and request created	Not recorded	—
Admin approves/rejects request	Request status updated correctly	Not recorded	—
Footer on customer and admin pages	Assignment label absent	Not recorded	—


See [`tests/TEST_PLAN.md`](tests/TEST_PLAN.md) for the full manual test checklist.
🌿 7. Git Commit History — Evidence to Complete
Use the actual entries on GitHub Commits to fill this table. Do not invent commits or backdate work.
Feature or fix	Actual commit URL
Initial project/database setup	Add link
Customer and Admin functionality	Add link
Footer correction	Add link if committed
README screenshot gallery	Add link if committed
AI log and verification documentation	Add link after committing


✅ 8. Reflection
AI assisted with interpreting requirements, choosing the PHP/MySQL stack, drafting code and documentation, and correcting problems in setup guidance and interface text. Human decisions were required to align the solution with available tools, understand Admin access, choose a realistic demonstration approach, and review the website copy. Real testing and meaningful Git commits remain essential evidence of the developer's work.
<p align="center"><strong>BoxRewards · Customer Loyalty Rewards Management System</strong></p><p align="center"><a href="README.md">⬅ Back to README</a> · <a href="https://github.com/SabihaGhumra317/Customer-Rewards">View Project on GitHub</a></p>
