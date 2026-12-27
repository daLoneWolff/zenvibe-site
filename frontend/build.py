from pathlib import Path
import json,re,html,os
D=Path('dist')
data=json.load(open('data.json'))
services=data['services']
cats=data['categories']
paths=data['paths']
def icon(i):return f'<svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{paths[i]}"/></svg>'
def image(f,alt=''):return f'<img loading="lazy" src="/assets/{f}" alt="{alt}">'
def a(url,name,cl=''):return f'<a class="{cl}" href="/{url+("/" if url else "")}">{name}</a>'
def btn(url,name):return a(url,name,'btn')
def contact(t,label='Discuss your project'):return f'<a class="btn" href="/contact-us/?topic={t}#enquiry">{label}</a>'
def head(l,t,link=''):
 return f'<div class="heading"><div><div class="label">{l}</div><h2>{t}</h2></div>{link}</div>'
def section(body,cl=''):return f'<section class="{cl}"><div class="wrap">{body}</div></section>'
def grid(items):return '<div class="grid">'+''.join(items)+'</div>'
def fold(items):return ''.join(f'<details><summary>{q}</summary><p>{v}</p></details>' for q,v in items)
def filters(items):return '<div id="filters">'+''.join(f'<button aria-pressed="{str(i==0).lower()}" data-filter="{i}">{x}</button>' for i,x in enumerate(items))+'</div>'
pages={}
nav={'':'Home','services':'Services','our-solutions':'Our Solutions','projects':'Projects','blog':'Blog'}
company={'about-us':'About us','our-clients':'Our clients','testimonials':'Testimonials','careers':'Careers','faq':'FAQ','contact-us':'Contact us'}
titles=nav|company
def page(k,title,desc,body,tag='',kind='WebPage',private=False):
 parent=k.split('/')[0]
 if k:
  crumb=a('','Home')+' / '+(a(parent,titles[parent])+' / ' if k!=parent else '')+title
  body=f'<div class="intro"><div class="wrap"><div class="crumb">{crumb}</div><div class="label">{tag or "Vibezen Technology"}</div><h1>{title}</h1><p>{desc}</p></div></div>'+body
 pages[k]=(title,desc,body,kind,private)
def feature(t,desc,more,side):
 return section(f'<div class="split"><div><h2>{t}</h2><p>{desc}</p>{more}</div><div>{side}</div></div>')
paths.extend(['M3 19h18M5 19V8l7-5 7 5v11M9 19v-6h6v6M12 8v1','M5 3h14v18l-3-2-4 2-4-2-3 2zM9 8h6M9 12h4','M4 6h16v13H4zM12 3v3M8 11v2m8-2v2M1 10v5m22-5v5M10 16h4','M3 11l14-6v14L3 14zM6 15l2 5h3l-2-5M20 9q3 3 0 6','M10 3a7 7 0 1 0 .01 0M15 15l6 6','M3 4l6 16 2-7 7-2zM14 14l7 7'])
exec(Path('product.py').read_text())
exec(Path('sections.py').read_text())
sv=[]
slugs='website-development mobile-app-development custom-software web-hosting google-ads meta-ads product-branding ui-ux-design seo'.split()
brief=['Which pages and features do you need? Share your domain, existing content and a website you like.','Describe who will install the app, which devices they use and the first task they should complete.','Show us a spreadsheet or workflow with private details removed. Identify who edits each record.','Share your domain, current platform, storage needs and typical monthly traffic. Never send passwords.','Tell us your target location, most important service and monthly advertising budget.','Share your audience, campaign objective and the photos or videos you already have.','Bring your brand name, packaging dimensions and examples of where your identity will appear.','List the screens that cause confusion and the tasks you want people to complete faster.','Share your URL, priority search topics and the locations you serve.']
exec(Path('service_pages.py').read_text())
for i,(name,c,n,short,desc) in enumerate(services):
 url='services/'+slugs[i]
 sv.append(f'<a class="tile" data-cat="{c}" href="/{url}/">{icon(n)}<h3>{name}</h3><p>{short}</p><b>Explore service</b></a>')
for i in range(len(services)):servicepage(i)
page('services','IT services in Nepal','Choose the right support for your website, software, infrastructure or marketing.',section(filters(cats)+grid(sv)),'Our services')
sol=[]
examples=[]
solutions=[
('construction-management','Construction management','Keep site updates, costs and milestones together from the first estimate to handover.','Site supervisors and office teams','Select a phase to inspect its progress.',['Foundation','Structure','Finishing']),
('billing','Billing software','Prepare invoices and track outstanding payments across your business.','Retailers and service businesses','Change the quantity to calculate a sample invoice.',[]),
('ai','AI for business','Explore how an AI assistant could answer common questions and guide visitors to the right service.','Sales and customer support teams','Choose a question to preview a scripted response.',[])]
for i,(slug,name,desc,who,hint,phases) in enumerate(solutions):
 url='our-solutions/'+slug
 demo=['<select aria-label="Construction phase" id="phase">'+''.join(f'<option value="{v}">{x}</option>' for v,x in zip([100,74,26],phases))+'</select><progress value="100" max="100"></progress><output>100% complete</output>','<label>Units at NPR 750 each<input id="qty" type="number" min="1" max="999" value="2"></label><output>NPR 1,500</output>','<button class="question">Where are you based?</button><button class="question">Can I request a demo?</button><output>Choose a question above.</output>'][i]
 art='<div class="demo d'+str(i)+'"><small>Illustrative example</small><h3>'+['Site progress','Invoice calculator','AI assistant'][i]+'</h3><p>'+hint+'</p>'+demo+'</div>'
 examples.append(art)
 solution(i,url,slug,name,desc,who,art)
exec(Path('solutions.py').read_text())
photos=['pokhara.jpg','nepal-handicrafts.jpg','kathmandu-market.jpg']
projects=[];posts=[];projectdata=[];entries=[]
def story(url,pic,label,title,txt):
 return a(url,image(pic)+f'<div class="pad"><span class="label">{label}</span><h3>{title}</h3><p>{txt}</p></div>','story')
for i,(slug,title,desc,idea) in enumerate([
 ('travel','Pokhara travel planner','A mobile itinerary for comparing lakeside activities.','Travellers choose their dates, compare trip lengths and send the selected itinerary to a local operator. The enquiry includes group size and pickup location so the operator can quote in one reply.'),
 ('craft','Handicraft storefront','An online catalogue for locally made goods.','Shoppers browse by craft, compare sizes and check material details before enquiring. A maker profile next to each item explains where it came from.'),
 ('retail','Retail sales dashboard','A daily view of sales across neighbourhood shops.','A shop owner checks open balances and compares daily totals by branch. Selecting a branch reveals invoices that need follow-up before closing time.')]):
 url='projects/'+slug

 projectview(i,url,title,desc,idea)
for i,(slug,title,desc,parts) in enumerate([
 ('tourism-website','What a trekking website should show before booking','Help travellers decide whether a trip fits their schedule and experience.',[('Start with the practical details','Put the duration, starting point, walking time and season near the trip title. A visitor with five days available should know immediately whether your route fits.'),('Show one day at a time','Give each day a starting point, destination and overnight stop. Keep the full itinerary accessible on mobile without forcing a PDF download.'),('Make the enquiry specific','Carry the trip name into the enquiry form. Ask for group size and preferred dates so the reply can answer the traveller’s actual question.')]),
 ('online-store','Planning a catalogue for handmade goods','Give shoppers enough detail to choose a size, finish and delivery option.',[('Organise around the buyer','Group items by how a customer shops, such as home decor or gifts. Reserve internal stock codes for the order record.'),('Photograph for scale','Show a familiar object beside the item and include dimensions. Photograph handmade variations so buyers understand what may change.'),('Test one order','Ask someone unfamiliar with the catalogue to select a finish, find delivery details and enquire from their phone. Record where they pause.')]),
 ('billing-workflow','When to move beyond billing spreadsheets','Three checks to make before choosing a billing system.',[('Trace a single invoice','Follow an order from quotation to payment. Count how often staff retype the same customer name, price and reference number.'),('Check partial payments','Use a sample bill of NPR 5,000 and record a payment of NPR 2,000. Can another team member find the remaining NPR 3,000 without asking you?'),('Plan your transition','Test a small set of records before moving everything. Compare balances, check exports and agree who will maintain the new records.')])]):
 url='blog/'+slug
 entries.append((url,title,desc,parts))
 posts.append(blogcard(i,url,title,desc))
 custom(url,title,desc,section('<div class="postlead"><div>'+a('blog','All articles','more')+'<div class="label">'+['Web design','Commerce','Software'][i]+'</div><h1>'+title+'</h1><p>'+desc+'</p></div>'+image(photos[i])+'</div>','tint')+articleview(i,parts).replace(image(photos[i]),''),'BlogPosting')
page('blog','Blog','Practical guides to building a digital presence and choosing software for your business.',section(feed(posts),'articles'),'Insights from Vibezen','Blog')
faqs=[('How do I start a project?','Send a short description of your goal, timeline and budget through our contact page. An early idea is enough for a first conversation.'),('Can you improve an existing website?','Yes. Share the public URL and explain what you want to improve, such as mobile navigation, editing or enquiry flow.'),('How much will my website cost?','Pricing depends on the pages, integrations and content required. Ask for a written scope covering setup, recurring hosting and maintenance.'),('Can I see a software demo?','Open Our Solutions, select construction management, billing or AI, then choose Request a demo to prepare your enquiry.'),('Do you offer hosting and ongoing support?','Yes. We can discuss hosting, migration, backups and support as separate parts of your proposal.'),('Can you manage Google and Meta ads?','Yes. Tell us your target audience, location and advertising budget so we can plan the right campaign.'),('Where is Vibezen based?','Our team is based in Kalanki, Ward 14, Kathmandu, Nepal. Call +977 9746230853 to arrange a conversation.')]
page('faq','Frequently asked questions','Find answers about costs, project planning, hosting and software demos.',section('<article><label>Search questions<input type="search" id="search" placeholder="Try hosting or pricing"></label><p id="empty" hidden>No results. Try another word or contact our team.</p>'+fold(faqs)+'</article>'),'FAQ')
about=feature('A local technology partner','From our base in Kalanki, Kathmandu, we bring design, engineering and marketing together. We work with business owners to understand their customers and simplify daily work.',btn('services','Our services'),image('kathmandu-team.jpg','Team working together in an office'))
page('our-clients','Our clients','Preview Vibezen Technology’s client gallery and reviews. Logos and testimonials are illustrative samples.',section(head('Industries','Who we work with')+grid([story('projects/'+s,photos[i],'View concept',t,d) for i,(s,t,d) in enumerate([('travel','Travel and tourism','Bookings and trip enquiries.'),('craft','Artisans and makers','Digital catalogues and branding.'),('retail','Retail businesses','Billing and inventory workflows.')])])),'Our community',private=True)
source=Path('sample.txt').read_text()
reviews=re.findall('quote:\\s*"([^"]+)"',source)
assert len(reviews)==3
page('testimonials','Testimonials','These sample reviews show the page layout. They are illustrative and do not represent verified endorsements.',section(grid([f'<div class="tile"><div class="label">Sample review</div><blockquote>“{q}”</blockquote><strong>{t}</strong></div>' for q,t in zip(reviews,['Travel','Marketing','Retail'])])),'Community voices',private=True)
page('careers','Careers','Interested in building software for businesses in Nepal? Introduce yourself to our Kathmandu team.',feature('Open applications','There are currently no published job listings. You can send a portfolio and a short introduction for future roles in engineering, design or marketing.','<a class="btn" href="mailto:vibezentechnology@gmail.com?subject=Open%20application">Email your portfolio</a>',image('kathmandu-team.jpg')),'Work with us')
options=''.join(f'<option value="{s}">{v[0]}</option>' for s,v in zip(slugs,services))+''.join(f'<option value="{s}">{n} demo</option>' for s,n,*_ in solutions)
contacts='<a href="tel:+9779746230853">+977 9746230853</a><a href="mailto:info@vibezentechnology.com">info@vibezentechnology.com</a><a href="mailto:vibezentechnology@gmail.com">vibezentechnology@gmail.com</a><a href="https://wa.me/9779746230853">Chat on WhatsApp</a>'
options+=''.join(f'<option value="hosting-{j}-{period}">{name} hosting · {period}</option>' for j,(name,*_) in enumerate(plans) for period in ['monthly','yearly'])+'<option value="hosting-server">VPS or cloud server</option>'
hero=Path('hero-source.html').read_text().split('<main>')[1].split('<div id="quick"')[0].replace('#services','/services/').replace('#products','/our-solutions/').replace('View products','Our Solutions').replace('src="v.webp"','src="/assets/v.webp" fetchpriority="high"')
quick='<div class="wrap" id="quick">'+ '<i></i>'.join(a('services/'+slugs[i],icon(i)+n) for i,n in enumerate(['Web development','Mobile apps','Software','Hosting','Google Ads']))+'</div></div>'
home=hero+quick+section(head('What we do','Our services',a('services','All services','more'))+grid(sv[:4]+[sv[9],sv[6]]))+home_solutions()+section(head('Selected concepts','Projects',a('projects','All projects','more'))+grid(projectrows))+questions()+section(head('Blog','Latest insights',a('blog','All articles','more'))+feed(posts))
industry=''
for i,(industryName,copy,url,img) in enumerate([
 ('Construction','Bring field reports and office planning together. Review a sample project timeline and explore how supervisors can track progress.','our-solutions/construction-management','kathmandu-team.jpg'),
 ('Retail','Create an invoice and check its total before sharing it with a customer. Explore a billing workflow for your shop.','our-solutions/billing','kathmandu-market.jpg'),
 ('Tourism','Help travellers find the right experience, compare itineraries and send a booking enquiry from a phone.','projects/travel','pokhara.jpg'),
 ('E-commerce','Present your catalogue online and help customers compare sizes, finishes and delivery options.','services/website-development','nepal-handicrafts.jpg')]):
 industry+=f'<div class="split panel" {"" if not i else "hidden"}><div>{icon([6,7,3,0][i])}<h3>{industryName}</h3><p>{copy}</p>{btn(url,"View concept" if i==2 else "Explore options")}</div></div>'
home=home.replace('<section class=""><div class="wrap"><div class="heading"><div><div class="label">Selected concepts',section('<div class="markets"><div>'+head("Industries","Solutions by industry")+'<div class="industry">'+''.join(f'<button aria-pressed="{str(i==0).lower()}">{t}</button>' for i,t in enumerate(["Construction","Retail","Tourism","E-commerce"]))+'</div></div>'+industry+'</div>','sector')+'<section class=""><div class="wrap"><div class="heading"><div><div class="label">Selected concepts')
page('','Software development & IT services in Nepal','Kathmandu-based Vibezen Technology builds websites, apps and software and offers cloud hosting, Google Ads, Meta Ads and branding in Nepal.',home)
brand=a('','<img src="/assets/vibezen-mark.svg" width="48" height="43" alt=""><span>Vibezen<small>Technology</small></span>','brand')
def links(items,k=None):return ''.join(a(u,n,'active' if k==u else '') for u,n in items.items())
domain='https://vibezentechnology.com'
def mega_nav(k):
 current=k.split('/')[0]
 groups=[('Development',0,[0,1,2]),('Design & branding',5,[7,6]),('Digital marketing',4,[9,4,5,8]),('Hosting',3,[3])]
 service='<div class="vzChooser serviceChoose">'
 picked=next((i for i,(_,_,ids) in enumerate(groups) if any(k=='services/'+slugs[j] for j in ids)),0)
 for i,(name,ic,ids) in enumerate(groups):
  chosen=i==picked
  subtitle=['Web, apps & software','Interfaces & brand identity','Ads, search & campaigns','Cloud & server care'][i]
  service+=f'<button type="button" class="vzPick tone{i}" id="tab{i}" aria-controls="group{i}" aria-expanded="{str(chosen).lower()}">{icon(ic)}<span>{name}<small>{subtitle}</small></span></button>'
  cards=''
  for j in ids:
   t,_,n,desc,_=services[j]
   cards+=a('services/'+slugs[j],icon([0,1,2,3,4,9,5,11,10,4][j])+f'<span><strong>{t}</strong><small>{desc}</small></span>','entry')
  if i==3:
   for path,ic,label,info in [('/services/web-hosting/#explore',2,'Hosting packages','Compare Starter, Business and Cloud plans.'),('/services/web-hosting/#servers',3,'Server management','Explore managed VPS and cloud setups.')]:
    cards+=f'<a class="entry" href="{path}">{icon(ic)}<span><strong>{label}</strong><small>{info}</small></span></a>'
  service+=f'<div class="vzInfo tone{i}" id="group{i}" role="region" aria-labelledby="tab{i}" {"" if chosen else "hidden"}><div class="svcHead">{name}</div><div class="svcList">{cards}</div></div>'
 service+='</div><div class="vzCompare">'+a('services','Explore all services →')+a('contact-us','Discuss a project →')+'</div>'
 illustrations=['M3 19v-2a9 9 0 0 1 6-8.5M15 8.5a9 9 0 0 1 6 8.5v2M9 13V6h6v7M2 17h20v3H2z','M5 21V3l3 2 4-2 4 2 3-2v18l-3-2-4 2-4-2zM9 9h6M9 13h3m3 0h.1','M12 3q0 9 9 9-9 0-9 9 0-9-9-9 9 0 9-9ZM19 2v5m-2.5-2.5h5M5 17v4m-2-2h4']
 solution='<div class="vzChooser">'
 picked=next((i for i,(slug,*_) in enumerate(solutions) if k=="our-solutions/"+slug),0)
 for i,(slug,name,desc,*_) in enumerate(solutions):
  url='/our-solutions/'+slug+'/'
  mark=f'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-linecap="round" stroke-width="1.7" aria-hidden="true"><path d="{illustrations[i]}"/></svg>'
  topics=['Projects & costs','Invoices & payments','Customer support'][i]
  links_out=''.join(f'<a href="{url}{anchor}">{label}<span aria-hidden="true">→</span></a>' for anchor,label in [('#features','Features'),('#pricing','Pricing'),('#px-preview','Try demo')])
  solution+=f'''<button type="button" class="vzPick tone{i}" id="pick{i}" aria-expanded="{str(picked==i).lower()}" aria-controls="product{i}">{mark}<span>{name}<small>{topics}</small></span></button>
  <div class="vzInfo tone{i}" id="product{i}" role="region" aria-labelledby="pick{i}" {"" if picked==i else "hidden"}><a class="vzTitle" href="{url}">{name} →</a><p>{desc}</p><div class="vzShortcuts">{links_out}</div><a href="{url}#request" class="vzRequest">Request a demo →</a></div>'''
 solution+='</div><div class="vzCompare"><a href="/our-solutions/">Compare all solutions →</a><a href="/contact-us/">Talk to our team</a></div>'
 def menuitem(key,contents):
  return f'<div class="branch"><button class="trigger {"active" if current==key else ""}" aria-controls="mega-{key}" aria-expanded="false">{nav[key]}</button><div class="fly" id="mega-{key}" hidden>{contents}</div></div>'
 return links({'':'Home'},current)+menuitem('services',service)+menuitem('our-solutions',solution)+links({'projects':'Projects','blog':'Blog'},current)

addpages()
entries.append(('blog/mobile-enquiry','Can customers reach you on a phone?','Test the path from a first visit to a successful enquiry.',[('Begin on a service page','Open a service page from a message on your phone. Without using the main menu, see how quickly you can find the right person to contact.'),('Try the form with one hand','Check whether the keyboard covers the next field. Make optional questions easy to skip and keep labels visible while people type.'),('Follow the message','Send a test enquiry and ask a colleague to find it. Check that the service, contact details and message arrived together. If the form opens an email draft, explain the extra send step before visitors begin.')]))
exec(Path("archives.py").read_text())
exec(Path("motion.py").read_text())
exec(Path('legal.py').read_text())
urls=[]
for k,(title,desc,body,kind,hidden) in pages.items():
 folder=D/k;folder.mkdir(exist_ok=True,parents=True)
 url=domain+'/'+(k+'/' if k else '')
 if not hidden:urls.append(url)
 canonical=title+' | Vibezen Technology'
 meta=html.escape(desc)
 schema={'@context':'https://schema.org','@type':kind,'url':url,'name':title,'description':desc}
 org={'@type':'Organization','name':'Vibezen Technology','url':domain+'/','telephone':'+9779746230853','email':'info@vibezentechnology.com','logo':domain+'/assets/vibezen-mark.svg'}
 schema['provider' if kind=='Service' else 'publisher']=org
 if kind=='BlogPosting':schema.update(headline=title,author=org,image=domain+re.search('src="([^"]+)',body)[1])
 robots='noindex,follow' if hidden else 'index,follow'
 bar=f'<header><div class="wrap bar">{brand}<nav id="nav">{mega_nav(k)}<details class="drop"><summary>Company</summary><div>{links(company,k)}</div></details></nav><div class="tools"><button id="theme" aria-label="Switch to dark theme"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round"><path class="moon" d="M21 14a9.5 9.5 0 0 1-11-11 9.5 9.5 0 1 0 11 11Z"/><path class="sun" d="M17 12a5 5 0 1 1-10 0 5 5 0 1 1 10 0M12 1v2m0 18v2M1 12h2m18 0h2M4 4l2 2m12 12 2 2M4 20l2-2M18 6l2-2"/></svg></button>{contact("demo","Request a demo")}</div><button id="menu" aria-label="Toggle navigation" aria-expanded="false" aria-controls="nav">☰</button></div></header>'
 if k.startswith("our-solutions/"):bar=bar.replace("/contact-us/?topic=demo#enquiry","#request")
 footer=foot(k)
 cta=''
 out=f'''<!doctype html><html lang="en-NP"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{html.escape(canonical)}</title><meta name="description" content="{meta}"><meta name="robots" content="{robots}"><link rel="canonical" href="{url}"><meta property="og:title" content="{html.escape(canonical)}"><meta property="og:description" content="{meta}"><meta property="og:url" content="{url}"><meta property="og:type" content="{'article' if kind=='BlogPosting' else 'website'}"><meta property="og:image" content="{schema.get('image',domain+'/assets/v.webp')}"><link rel="icon" href="/assets/vibezen-mark.svg"><script>try{{if(localStorage.getItem("vz-theme")==="dark")document.documentElement.dataset.theme="dark"}}catch{{}}</script><link rel="stylesheet" href="/assets/style.css"><link rel="stylesheet" href="/assets/theme.css"><link rel="stylesheet" href="/assets/archive.css"><link rel="stylesheet" href="/assets/motion.css"><link rel="stylesheet" href="/assets/services.css"><link rel="stylesheet" href="/assets/solutions.css"><link rel="stylesheet" href="/assets/footer.css"><script type="application/ld+json">{json.dumps(schema)}</script></head><body id="top"><a class="skip" href="#content">Skip navigation</a>{bar}<main id="content">{body}{cta}</main>{footer}<script src="/assets/main.js"></script><script src="/assets/motion.js"></script><script src="/assets/services.js"></script><script src="/assets/solutions.js"></script><script src="/assets/footer.js"></script></body></html>'''
 (folder/'index.html').write_text(out)
(D/'robots.txt').write_text('User-agent: *\nAllow: /\nSitemap: '+domain+'/sitemap.xml\n')
(D/'sitemap.xml').write_text('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'+''.join('<url><loc>'+x+'</loc></url>' for x in urls)+'</urlset>')
print(len(pages),len(urls))