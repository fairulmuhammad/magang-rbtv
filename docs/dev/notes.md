listed problem found
1. two password verification if user want to make new user
2. option to show password when make new user
3. validate form password with strength like 8 char use lowercase uppercase number like that
4. i just found this issue recently. idont know where i do thing wrong but when i create new user name writer-fairul email writer-fairul@rbtv.com with password writer123 from admin side then i try to log in as the writer itselt with those credentials it say this credentilas doesnt match any database record
5. too slow load time. u can check it out on telescope. (too much duration and i think we could perform this web app better)
///
other new notes for problem
1. image issue, when i login as a writer and write an article and upload a photo as a draft article sucsess, then i login as a editor to review the content that writer has been submitted. the photo gone. i offering u 2 type of solution. a. fix this issue to maintain  the image, 2 use local storage for all of the image in web app. u know like whole gallery inside the app so writer or editor or even admin could upload image in one page then everyone coould just use it
2. page load time still has too much time to load. u can inspect the load time of the magang-server-app container inside docker to see the load time. i dont know it because of this local development or what but it takes too much time and feel soo heavy

this is the example
Requests
Search Tag
Verb	Path	Status	Duration	Happened	
GET	/admin/articles	200	4270ms	2:40m ago	
GET	/article/pemimpin-hizbullah	200	3691ms	3:08m ago	
GET	/	200	3952ms	3:24m ago	
GET	/admin/articles/pemimpin-hizbullah/edit	200	4251ms	9m ago	
GET	/admin/articles	200	4227ms	9m ago	
GET	/admin	200	3658ms	10m ago	
GET	/admin/articles/pemimpin-hizbullah/edit	200	4063ms	11m ago	
GET	/admin/articles	200	4267ms	11m ago	
GET	/admin	200	3975ms	12m ago	
GET	/admin/login	200	3585ms	12m ago	
POST	/admin/logout	302	3431ms	12m ago	
GET	/admin/articles	200	4179ms	12m ago	
GET	/admin/articles/pemimpin-hizbullah/edit	200	4124ms	14m ago	
GET	/admin/articles	200	6426ms	14m ago	
GET	/admin/articles/create	200	4940ms	24m ago	
GET	/admin/articles	200	4687ms	24m ago	
GET	/admin	200	3643ms	25m ago	
GET	/admin/login	200	3433ms	25m ago	
POST	/admin/logout	302	3356ms	26m ago	
GET	/admin/users	200	3799ms	26m ago	
GET	/admin/users/7/edit	200	3818ms	26m ago	
GET	/admin/users/create	200	3759ms	27m ago	
GET	/admin/users	200	3825ms	27m ago	
GET	/admin/users	200	3747ms	27m ago	
GET	/admin/users/6/edit	200	4031ms	28m ago	
GET	/admin/users/create	200	3935ms	29m ago	
GET	/admin/users	200	4395ms	29m ago	
GET	/admin	200	5256ms	30m ago	
GET	/admin/login	200	7430ms	30m ago	
GET	/	200	17812ms	31m ago	



////
notes admin side

1. aight maybe we could do that. do this
    Notify editor/admin when writer clicks Submit to Editor.
    Notify writer when editor sends Revision.
    Notify writer when editor/admin Approves or Publishes.
    Stop “new article created” notification on draft creation (to avoid early noise).
    What it adds:

    
    Notification workflow confusion
    You expect editor notifications when writer submits an article, but currently no incoming notification appears.
    You want a clear explanation of current notification setup and what is missing.
    Article action/button workflow request
    Writer flow should be explicit:
    Save as Draft
    Submit to Editor
    Cancel
    You want to remove ambiguous actions (save and edit wording overlap).
    Proposed editorial workflow
    Roles: writer, editor, admin
    Statuses: draft, submitted, revision, approved, published

2. lets breakdown issue number 1
    a. notify editor when writer click submit to editor
    this button only came up when we login as a writer. when we log as a admin maybe we change the button into post or something like that not submiit to editor
    b. for editor, create a revision menu. i dont know what is called but if editor make a revision or ask a writer to revision about something on arcticle, when it click send, the writer get notificaion know what type of revision should he do. maybe we could do something like comment on some section or function similiar to it
    c. make the status more clear for the workflow, which is draft, submitted, revision, approved, and published. like it shows on the menu to. but make it spatial. where should be on writer side. and what should be on editor side. u can discuss it with me first


/// new notes about role and workflow
1. just change the display name of this each role into
    a. admin -> redaktur
    b. editor -> supervisor
    c. writer -> writer
2. so this is the real workflow that will be implemented on this system
    create this workflow
    ini adalah alur kerja redaksi pada portal berita kabar jogja
    penulis membuat draft artikel -> submit ke editor untuk proses review -> editor memberi notes bagian untuk revisi -> kirim notes ke penulis tentang bagian yang harus di revisi -> penulis memperbaiki tulisan atau draft artikel yang sudah diberi notes revisi oleh editor -> penulis mengirim artikel kembali ke editor yang sudah di revisi ->  editor approve revisi dari penulis -> editor mengirim draft artikel ke admin atau redaktur untuk keputusan terakhir bahwa atikel tersebut akan publish atau archieved. admin memiliki kendali penuh untuk keputusan terakhir artikel. hanya admin yang dapat publish dan sebagainya
    Workflow Detail (Step-by-Step)
    Step 1 — Penulis
    Membuat artikel
    Status: Draft

    ➡ Action:

    Submit ke editor
    Status → Submitted
    Step 2 — Editor (Review Awal)
    Menerima artikel
    Status → Under Review

    ➡ Decision:

    Jika perlu revisi:
    Tambahkan catatan (notes)
    Status → Revision Requested
    Jika langsung layak:
    Status → Approved by Editor
    Step 3 — Penulis (Revisi)
    Menerima notes dari editor
    Memperbaiki artikel

    ➡ Action:

    Kirim ulang hasil revisi
    Status → Revised
    Step 4 — Editor (Validasi Revisi)
    Review ulang hasil revisi

    ➡ Decision:

    Jika masih kurang:
    Status → Revision Requested (loop kembali ke penulis)
    Jika sudah OK:
    Status → Approved by Editor

    ➡ Action:

    Kirim ke admin
    Status → Final Review
    Step 5 — Admin / Redaktur (Final Decision)
    Memiliki kontrol penuh

    ➡ Decision:

    Publish artikel
    Status → Published
    Atau tidak layak:
    Status → Archived

3. u can add audit log for each step and notified about it
4. use case
    [Writer]
    - Create Article
    - Edit Draft
    - Submit Article
    - View Notes
    - Revise Article

    [Editor]
    - Review Article
    - Add Notes
    - Request Revision
    - Approve Article

    [Admin]
    - Final Review
    - Publish Article
    - Archive Article
    - Override Article Status
5. activity diagram
    Start
    ↓
    Writer creates article (Draft)
    ↓
    Submit article
    ↓
    Editor reviews
    ↓
    [Decision: Need revision?]

    YES → Add Notes → Send to Writer → Writer revises → Resubmit → Back to Editor

    NO → Approve Article
    ↓
    Send to Admin
    ↓
    Admin Final Review
    ↓
    [Decision]

    Publish → End
    Archive → End
6. state diagram
    [DRAFT]
    ↓ submit
    [SUBMITTED]
    ↓ review
    [UNDER_REVIEW]

    [UNDER_REVIEW]
    → request revision → [REVISION_REQUESTED]
    → approve → [APPROVED]

    [REVISION_REQUESTED]
    ↓ revise
    [REVISED]
    ↓ review
    [UNDER_REVIEW]

    [APPROVED]
    ↓ send to admin
    [FINAL_REVIEW]

    [FINAL_REVIEW]
    → publish → [PUBLISHED]
    → archive → [ARCHIVED]

    

    // new notes from antigravity
    1. improve homepage. its kinda boring and need some new update ui (need update asap -7)
    2. workflow on dashboard admin redaktur need to be updated on redaktur queue 
        Redaktur Queue
        Final review articles waiting for publication.

        Final Review Queue

        Ready for final approval or publish

        0
        Open queue
        i tthink need more value, like if supervisor send approval of draft article it should be plus 1 first then admin can view which article need to be review, then after review they can approve or reject it. i dont know the logic of this value but it seems kinda off (need update asap -2)

    3. on dashboard admin writer, spesificly on creating article, writer can input the content, the block content not active, and cannot write any text on section content. it kinda same probelem when i build this feature at the first, but i dont remember is it on migration or not (need update asap -1)
    4. create one click setup like start.sh that can setup the enviroment directly without need to run multiple command. include from create container, setup database, migrate, and seed, and run the server and one something u do earlier using php fix-schema.php. this is important because i runn this project run on two different machine, one on my laptop and one on the remote server. on thre remote server rn is kinda facing the same issue. i want this setting so everyone can run this project easily (need update asap -5)
    5. based on the current condition on pest test and php unit, i want to create blackbox testing, gimme the scenario and match it to the test (need update asap -3)
    6. update ci for github action (need update asap -4)
    7. please read all of the code and ensure that the problem previously that db wiped out do not happened again. because this is really important. (need update asap -6)
    8. prepare bab 3 (need update asap -8)

    ///// notes enhancement ui on admin page
    1. the arrow button on sidebar looklike a back button, can u change into something like hamburger so its match the function as a sidebar to show the menu
    2. on page create article, just make it inactive or invinsible the toggle feature article, trending article, and popular article
    3. the logo for categories, tags, and users
    4. there is one card on each dashboard admin page that show admin name and there is the button sign out. so the card contain "welcome admin rbtv" and "sign out" button. can u remove that sign out button and move to navbar so it more visible. so on the navbar would be notification, profile, and sign out
    5. and on admin page who has role admin or redaktur, there is a card that show all of the status of each role like writer, supervisor and redaktur, can u make the redaktur role only show card for redaktur.
    
//notes
1. kenapa saat writer membuat artikel pertama kalinya dan menyimpan pada status draft. semua role seperti admin atau editor dapat melihat status tersebut dan dapat melakukan edit. bahkan belum menekan tombol submit to editor namun editor sudah dapat melihat status atau isi artikel dari saat dibuat.
2. kemudian saat writer sumbit artikel ke editor. kemudian editor merubah status artikel menjadi under_review. mengapa redaktur mendapatkan tombol yang sama seperti editor yang berisi.
ini pada dashboard redaktur dan artikel yg sama  save draft, request revision, approve and send to redaktur, return to draft, archieve, cancel
ini pada dashboard redaktur dan artikel yg sama  save draft, request revision, approve and send to redaktur, return to draft, cancel
3. saat status sudan berubah menjadi revisied. button pada dashoard redaktur dan editor sama sama memiliki button start review
4. saat status sudah berubah approve and redaktur by editor or supervisor. the editor and the redaktur has button send to final review. both role has accses to view and click its button.
5. saat tombol send to final review di klik maka status artikel akan berubah menjadi final review by redaktur, button disini sudah sesuai untuk each role. hanya redaktur yang dapat memutuskan bisa publish atau archieve atau return to draft. 