# Test results (final version)

Tested on December 8, 2026 on the final version of the project.
Automated tests: `php artisan test` gave 15 passed (102 assertions). See `docs/screenshots/fig20-test-output.png`.
Figure numbers refer to the final documentation and the files in `docs/screenshots/`.

| ID | Test | Actual result | Pass / Fail |
| --- | --- | --- | --- |
| TC-01 | Catalog search and filter | The Projectors filter showed only Projectors (fig04). The search "zzzz" showed "No equipment matched your search." (fig21). FILL IN: result of searching "HDMI". | FILL IN |
| TC-02 | Contact form | The empty form showed "required" errors for name, email and message (fig05). A valid message showed "Thanks! Your message has been sent." (fig22). FILL IN: is there a new row in the contact_messages table? | FILL IN |
| TC-03 | Borrow form validation | Automated test passed (fig20). | Pass |
| TC-04 | Successful borrow with 2 items | Request CCS-20261208-GJ0M was created with status Pending (fig07). The automated test with 2 items, which checks that stock goes down, passed (fig20). | Pass |
| TC-05 | Not enough stock | Automated test passed (fig20). | Pass |
| TC-06 | Failure inside the transaction | Automated test passed (fig20). | Pass |
| TC-07 | Track a request | Automated test passed (fig20). | Pass |
| TC-08 | Public pages still work | Automated test passed (fig20). | Pass |
| TC-09 | Same equipment picked twice | The form showed "Please select each equipment item only once (adjust quantity instead)." (fig23). | Pass |
| TC-10 | Last request is remembered | Automated test passed (fig20). | Pass |
| TC-11 | Admin: add equipment | Omni Extension cord (334) was added and "Equipment created successfully." showed (fig10, fig11). | Pass |
| TC-12 | Admin: add form validation | Automated test "create equipment validates and saves" passed (fig20). | Pass |
| TC-13 | Admin: edit equipment | Changed the stock of BenQ MS560 from 3 to 10000 and "Equipment updated successfully." showed (fig12, fig13). | Pass |
| TC-14 | Admin: delete equipment | The pop-up asked to confirm (fig14). After OK the item was removed and "Equipment deleted successfully." showed (fig15). | Pass |
| TC-15 | Admin: delete an item that was borrowed | Automated test "cannot delete equipment used in requests" passed (fig20). | Pass |
| TC-16 | Admin: change request status | Request CCS-20261207-DSLN was set to Ready (fig17). Request CCS-20261208-R4CU changed from Pending (fig18) to Completed with a green badge (fig16). Automated test passed (fig20). FILL IN: does the badge on /borrow/status match? | FILL IN |
| TC-17 | JSON API | /api/catalog returned count 12 (fig19). A category filter returned count 3 with only Projectors (fig24). Automated test passed (fig20). FILL IN: result of /api/catalog?q=Epson. | FILL IN |
