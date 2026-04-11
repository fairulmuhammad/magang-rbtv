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