paths.extend(['M5 3h4l2 5-3 2q2 4 6 6l2-3 5 2v4q0 3-4 2A19 19 0 0 1 3 7q-1-4 2-4Z','M2 5h20v14H2zM2 6l10 8L22 6','M12 22Q4 14 4 10a8 8 0 1 1 16 0q0 4-8 12M15 10a3 3 0 1 0-6 0 3 3 0 1 0 6 0','M12 2a10 10 0 1 0 .01 0M12 7a5 5 0 1 0 .01 0M12 12l9-9','M2 12Q12-3 22 12 12 27 2 12M15 12a3 3 0 1 0-6 0 3 3 0 0 0 6 0'])
def custom(key,title,summary,content,kind='WebPage',hidden=False):
 pages[key]=(title,summary,content,kind,hidden)
def textlink(url,text):return f'<a href="{url}">{text}</a>'
def enquiry(slug,price=False):
 return f'<a class="{"quote" if price else "btn"}" href="/contact-us/?topic={slug}{"-quote" if price else ""}#enquiry">{"Request pricing" if price else "Request a demo"}</a>'
def checklist(items):return '<ul class="checks">'+''.join('<li>'+x+'</li>' for x in items)+'</ul>'
def duo(left,right,cl=''):return section('<div class="split"><div>'+left+'</div><div>'+right+'</div></div>',cl)
def center(tag,title,desc):return f'<div class="center"><div class="label">{tag}</div><h1>{title}</h1><p>{desc}</p></div>'
def quickcard(t,d,ic):return '<div class="box">'+icon(ic)+'<h3>'+t+'</h3><p>'+d+'</p></div>'
def articleview(i,parts):
 toc=''.join(f'<a href="#part{n}">{t}</a>' for n,(t,d) in enumerate(parts))
 copy=''.join(f'<h2 id="part{n}">{t}</h2><p>{d}</p>' for n,(t,d) in enumerate(parts))
 return section('<div class="reading"><aside><strong>In this article</strong>'+toc+'<button class="copyurl">Copy article link</button></aside><article>'+image(photos[i])+ '<div class="byline">Vibezen Technology · Editorial team</div>'+copy+'</article></div>','readwrap')
features=[
 [('Site progress','Check the status of foundations, structural work and finishing by phase.'),('Milestone planning','Review upcoming tasks with the people responsible for the next stage.'),('Cost tracking','Compare estimated and recorded costs for each part of a build.')],
 [('Invoice creation','Enter quantities and unit prices to calculate totals in Nepali rupees.'),('Payment status','Distinguish paid invoices from balances that need attention.'),('Customer balances','Review what each customer owes before sending a reminder.')],
 [('Customer questions','Prepare answers to common questions about your business.'),('Service guidance','Help visitors choose a service based on what they want to do.'),('Enquiry handoff','Direct interested customers to a person for a quote or a demo.')]]
def solution(i,url,slug,name,desc,who,art):
 feats=features[i]
 mock=['<small>Site progress</small><strong>Structure · 74%</strong><progress value="74" max="100"></progress>','<small>Sample invoice</small><strong>NPR 1,500</strong><small>2 units × NPR 750</small>','<span>Do you offer demos?</span><span>Yes, choose a time with us.</span>'][i]
 price=f'<div class="rate"><small>Sample price · Preview only</small><strong>NPR {["4,999","999","2,999"][i]} <span>/ month</span></strong></div>' 
 actions='<div class="pair">'+enquiry(slug)+enquiry(slug,True)+'</div>'
 sol.append(f'<div class="offer"><div class="mini m{i}">{mock}</div><div class="inner">'+a(url,'<h3>'+name+'</h3>')+'<p>'+desc+'</p>'+checklist(t for t,d in feats)+a(url,'Features and preview','more')+price+actions+'</div></div>')
 custom(url,name,desc,product(i,slug,name,who,feats))
projectrows=[]
def mock(i):
 pic=image(photos[i])
 body=[
 f'<div class="lake">{pic}<b>Explore Pokhara</b></div><div class="trip">Phewa Lake <span>2 hrs</span></div><div class="trip">Lakeside walk <span>45 min</span></div>',
 f'<div class="catalog">{pic}<div><small>Handmade in Nepal</small><b>Valley crafts</b><div class="swatches"></div><span>View collection</span></div></div>',
 '<div class="chart"><small>Sales overview · Sample</small><b>NPR 84,250</b><div>'+''.join(f'<i style="height:{n}%"></i>' for n in [20,42,34,58,36,76,57,86,69,100])+'</div></div>'
 ][i]
 return f'<div class="scene scene{i}" aria-hidden="true"><div class="device"><div class="dots"><i></i><i></i><i></i></div>{body}</div></div>'
def blogcard(i,url,title,desc):
 return a(url,image(photos[i])+'<div><span class="label">'+['Web design','Commerce','Software'][i]+'</span><h3>'+title+'</h3><p>'+desc+'</p><b>Read article</b></div>','journal')
def feed(items):return '<div class="feed">'+''.join(items)+'</div>'
def questions():
 return section('<div class="ask"><div>'+head('FAQ','Questions before you start?')+a('faq','Browse all questions','more')+'</div><div>'+fold(faqs[:4]).replace('<details>','<details name="homefaq">').replace('<details name="homefaq">','<details name="homefaq" open>',1)+'</div></div>','tint')

def projectview(i,url,title,desc,idea):
 industry=['Tourism','E-commerce','Retail'][i]
 challenge=['Visitors need to know which activities fit a free afternoon before they contact a guide.','A photograph alone can leave buyers unsure of an item’s size, finish or availability.','Branch managers need a way to spot outstanding balances before closing their tills.'][i]
 tags=[['Mobile booking','Trip comparison','Enquiries'],['Online catalogue','Product filters','Maker profiles'],['Dashboard','Branch reports','Payment status']][i]
 projectdata.append((url,title,desc,industry,challenge,idea,tags))
 projectrows.append(f'<a data-cat="{i+1}" class="case worklink" href="/{url}/">'+mock(i)+f'<div class="caption"><small class="label">{industry} · Concept</small><h3>{title}</h3><p>{desc}</p><strong>View project</strong></div></a>')
 banner=duo(a('projects','All projects','more')+f'<div class="label">{industry} · Concept project</div><h1>{title}</h1><p>{desc}</p><a class="btn" href="#brief">Explore the design</a>',mock(i),'caselead')
 body=duo('<div class="label" id="brief">Design brief</div><h2>The challenge</h2><p>'+challenge+'</p><h3>The proposed experience</h3><p>'+idea+'</p>','<aside><div class="label">Project scope</div>'+checklist(tags)+'<p>This is a design concept, not a commissioned project.</p>'+contact(slugs[[1,0,2][i]],'Discuss a similar project')+'</aside>')
 custom(url,title,desc,banner+body,hidden=True)
def addpages():
 global options
 company.update({'our-team':'Our team'})
 custom('projects','Projects','Browse Vibezen design concepts for travel, commerce and retail.',section(center('Portfolio','Projects','Explore proposed designs for businesses in Nepal. These are illustrative concepts.')+filters(['All projects','Tourism','E-commerce','Retail'])+'<div class="grid projectsgrid">'+''.join(projectrows)+'</div>','portfolio'),hidden=True)
 for keys,items,label in [([k for k in pages if k.startswith('projects/')],projects,'Other concepts'),([k for k in pages if k.startswith('blog/')],posts,'More articles')]:
  for i,k in enumerate(keys):
   t,d,b,kind,hidden=pages[k]
   related=section('<h2>'+label+'</h2><div class="related">'+''.join(x for j,x in enumerate(projectrows if k.startswith("projects/") else items) if j!=i)+'</div>','tint')
   custom(k,t,d,b+related,kind,hidden)
 hero=duo('<div class="label">About Vibezen Technology</div><h1>Built in Kathmandu, <em>for businesses across Nepal.</em></h1><p>We design websites, develop software and help businesses reach customers online. Our work starts with the people who will use it every day.</p>'+btn('our-team','Meet our team'),image('kathmandu-team.jpg','Colleagues working together'),'soft aboutlead')
 values=section('<div class="related values">'+quickcard('Our mission','Make everyday work simpler for Nepali businesses, from answering a first enquiry to issuing the final invoice.',15)+quickcard('Our vision','A Nepal where a small shop, a construction team and a national enterprise can all access software that fits the way they work.',16)+'</div>','valueswrap')
 story=duo(image('kathmandu-market.jpg','A busy market street in Kathmandu'),head('Our approach','Start with a real task')+'<p>Before we design a screen, we ask a team to walk us through its day. Where do orders get lost? Which figures are entered twice? Those answers shape what we build and what we test.</p>'+btn('services','Explore services'),'tint')
 custom('about-us','About us','Meet Vibezen Technology, our mission and our vision for business software in Nepal.',hero+values+story,'AboutPage')
 page('our-team','Our team','Meet the disciplines behind a Vibezen project, from design to ongoing support.',section(grid([quickcard('Design','Maps customer journeys, tests layouts and creates the visual identity for your website or app.',5),quickcard('Engineering','Builds the website, app or software and looks after hosting and integrations.',2),quickcard('Digital marketing','Plans campaigns, measures enquiries and connects advertising to the right landing pages.',4)]))+duo('<h2>Interested in joining us?</h2>'+btn('careers','Explore careers'),image('kathmandu-team.jpg'),'tint'),'People at Vibezen')
 options+=''.join(f'<option value="{s}-quote">{n} pricing</option>' for s,n,*_ in solutions)
 cards=''.join(f'<a class="box" href="{link}">{icon(12+i)}<h3>{t}</h3><p>{d}</p><strong>{v}</strong></a>' for i,(t,d,v,link) in enumerate(channels))
 first=section(center('Contact Vibezen Technology','Let’s get connected','Planning a project, requesting a demo or looking for support? Choose how you’d like to reach us.')+grid([cards]),'get')
 form=f'''<form id="enquiry"><h2>Tell us what you have in mind</h2><div class="fields"><label>Full name<input autocomplete="name" name="person" required placeholder="Your name"></label><label>Email address<input type="email" name="email" autocomplete="email" required placeholder="you@example.com"></label><label>Phone (optional)<input type="tel" name="phone" autocomplete="tel" placeholder="+977"></label><label>Subject<select id="topic"><option>General enquiry</option><option value="demo">Software demo</option><option>Technical support</option>{options}</select></label></div><label>Your message<textarea rows="5" required name="message" placeholder="What would you like to discuss?"></textarea></label><button class="btn">Prepare email</button><small>Review the draft and send it in your email app. <a class="more" href="/privacy-policy/">Privacy Policy</a></small></form>'''
 helpbox='<aside class="support"><h2>We’re here to help</h2><p>For support, include your website address and a short description of what happened.</p><h3>Call our team</h3>'+textlink(channels[0][3],channels[0][2])+'<h3>Alternative email</h3>'+textlink('mailto:vibezentechnology@gmail.com','vibezentechnology@gmail.com')+'<h3>Quick contact</h3><a class="btn" href="https://wa.me/9779746230853">Chat on WhatsApp</a></aside>'
 office=duo('<div class="label">Head office</div><h2>Kalanki, Kathmandu</h2><p>Ward 14, Kathmandu, Nepal. Call ahead for the exact meeting point.</p><a class="btn" href="'+channels[2][3]+'">Open area map</a>','<div class="mapview"><iframe hidden loading="lazy" title="Kalanki neighbourhood in Kathmandu" data-src="https://www.google.com/maps?q=Kalanki,Kathmandu,Nepal&amp;z=14&amp;output=embed"></iframe><button type="button" id="showmap" class="btn">Load Google Map</button></div>','office')
 custom('contact-us','Contact us','Contact Vibezen Technology in Kalanki, Kathmandu for demos, pricing and technical support.',first+section('<div class="inquiry">'+form+helpbox+'</div>','tint')+office,'ContactPage')
channels=[('Call our team','Speak with us about a project or support request.','+977 9746230853','tel:+9779746230853'),('Email us','Send a brief, a question or a demo request.','info@vibezentechnology.com','mailto:info@vibezentechnology.com'),('Head office','Kalanki, Ward 14, Kathmandu, Nepal','View area map','https://www.google.com/maps/search/?api=1&query=Kalanki,Kathmandu,Nepal')]
def foot(key):
 cols=[
 ('Services',{'services/'+slugs[n]:t for n,t in [(0,'Web development'),(1,'Mobile apps'),(2,'Custom software'),(3,'Hosting'),(9,'Digital marketing'),(6,'Branding')]}|{'services':'All services'}),
 ('Solutions',{'our-solutions/construction-management':'Construction management','our-solutions/billing':'Billing software','our-solutions/ai':'AI for business','our-solutions':'All solutions'}),
 ('Company',{k:company[k] for k in ['about-us','our-team','our-clients','testimonials','careers']}),
 ('Explore',{'projects':'Projects','blog':'Blog','faq':'FAQ','contact-us':'Contact us'})]
 social=[('Facebook','https://www.facebook.com/vibezentechnology/'),('Instagram','https://www.instagram.com/vibezentechnology/'),('TikTok','https://www.tiktok.com/@vibezentechnology'),('WhatsApp','https://wa.me/9779746230853')]
 media=''.join(f'<a href="{href}" target="_blank" rel="noopener noreferrer" aria-label="{n}"><i style="--social:url(/assets/tech/{n.lower()}.svg)" aria-hidden="true"></i></a>' for n,href in social)
 callout='' if key=='contact-us' or key in legal_links else f'''<div class="summit"><div class="aura" aria-hidden="true"></div><div class="summitcopy"><h2>Let’s build <em>together.</em></h2><div>{btn('contact-us','Start a project')}<a class="chatnow" href="https://wa.me/9779746230853"><i></i>Chat on WhatsApp</a></div></div></div>'''
 directory=''.join(f'<details open class="directory"><summary>{title}</summary><div>{links(items)}</div></details>' for title,items in cols)
 info=f'''<div class="reachus">{brand}<div class="contactline">{icon(14)}<a href="{channels[2][3]}">Kalanki, Kathmandu, Nepal</a></div><div class="contactline">{icon(12)}<a href="tel:+9779746230853">+977 9746230853</a></div><div class="contactline">{icon(13)}<div><a href="mailto:info@vibezentechnology.com">info@vibezentechnology.com</a><a href="mailto:vibezentechnology@gmail.com">vibezentechnology@gmail.com</a></div></div><div class="network" role="group" aria-label="Social media">{media}</div></div>'''
 return f'''<footer class="basefoot"><div class="wrap">{callout}<div class="footgrid">{info}{directory}</div><div class="lastline"><span>© 2026 Vibezen Technology</span><div class="policylinks">{links(legal_links,key)}</div><a href="#top" class="totop">Back to top<svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 15l7-7 7 7"/></svg></a></div></div></footer>'''
