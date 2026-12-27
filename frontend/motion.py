tools=[('react','React','#00acce'),('wordpress','WordPress','#21759b'),('typescript','TypeScript','#3178c6'),('googleads','Google Ads','#4285f4'),('html5','HTML5','#e34f26'),('meta','Meta','#0866ff'),('tailwindcss','Tailwind CSS','#06b6d4'),('javascript','JavaScript','#d6a600'),('vite','Vite','#9554ff'),('css3','CSS3','#1572b6')]
def lane(group):
 icons=''.join(f'<div class="techname" style="--brand:{color}"><i style="--mark:url(/assets/tech/{slug}.svg)" aria-hidden="true"></i>{name}</div>' for slug,name,color in group)
 return '<div class="belt"><div class="set">'+icons+'</div><div class="set" aria-hidden="true">'+icons+'</div></div>'
def technology():
 return section('<div class="stack"><div><h2>Technologies <br>we use</h2><button class="stoptape" aria-label="Pause logo animation"><i aria-hidden="true"></i><span>Pause</span></button></div><div class="tape">'+lane(tools[:5])+lane(tools[5:])+'</div></div>','tech')
def insights():
 items=''
 for n,i in enumerate([3,0,1,2]):
  url,title,desc,_=entries[i]
  more=f'<p>{desc}</p><span>Read article →</span>' if not n else ''
  items+=a(url,f'<div class="readPhoto"><img src="/assets/{pictures[i]}" loading="lazy" alt=""></div><div><small>{catsblog[i]}　·　1 min read</small><h3>{title}</h3>{more}</div>','readStory')
 return section('<div id="blog">'+head('Vibezen blog','Latest insights',a('blog','All articles →','more'))+'<div class="readShelf">'+items+'</div></div>','readSection')
def numbers():
 nums=[(len(services),'services','Services'),(len(solutions),'our-solutions','Software solutions'),(len(projectdata),'projects','Project concepts'),(len(entries),'blog','Published guides')]
 paths_glance=['M3 5h18v14H3z M3 9h18 M6 7h.1 M9 7h.1 M10 12l-2 2 2 2 M14 12l2 2-2 2','M12 2 2 7l10 5 10-5z M2 12l10 5 10-5 M2 17l10 5 10-5','M3 6h7l2 3h9v11H3z M3 6V4h7l2 2h8v3 M8 14h8 M8 17h5','M12 6Q7 3 2 5v14q5-2 10 1 5-3 10-1V5q-5-2-10 1v14 M5 9l4 1 M15 10l4-1 M5 13l4 1 M15 14l4-1']
 items=''
 for (n,url,label),path in zip(nums,paths_glance):
  items+=a(url,f'''<span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="{path}"/></svg><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5 M6 5h13v13"/></svg></span><strong data-count="{n}">{n}</strong>{label}''')
 waves=''.join(f'<path d="M-30 {115+j*6} C90 {260+j*4} 185 {55+j*6} 295 {170+j*3} S490 240 565 270"/>' for j in range(19))
 return section(f'<div id="glance" class="glanceBoard"><div><svg aria-hidden="true" viewBox="0 0 500 250" preserveAspectRatio="none">{waves}</svg><h2>Vibezen <br>at a glance</h2></div>{items}</div>','glanceBand')
exec(Path("homestory.py").read_text())
exec(Path("showcase.py").read_text())
def homescreen():
 works='<div class="worktabs">'+''.join(f'<button aria-pressed="{"true" if i==0 else "false"}" data-work="{i}">{name}</button>' for i,name in enumerate(['All','Tourism','E-commerce','Retail']))+'</div>'
 faq=head('FAQ','Common questions',a('faq','All FAQs','more'))+'<div class="ask"><div><h3>Before we start</h3><p>Get answers about planning, costs and ongoing support.</p>'+a('contact-us','Ask another question','more')+'</div><div>'+fold(faqs[:6]).replace('<details>','<details name="homefaq">').replace('<details name="homefaq">','<details name="homefaq" open>',1)+'</div></div>'
 prefix=home.split('<section class=""><div class="wrap"><div class="heading"><div><div class="label">Selected concepts')[0]
 prefix=prefix.replace(section(head('What we do','Our services',a('services','All services','more'))+grid(sv[:4]+[sv[9],sv[6]])),specialty())

 return prefix.replace(quick,quick+identity(),1).replace('<section class="sector">',process_home()+'<section class="sector">')+technology()+highlights(works)+client_wall()+review_home()+section(faq,'tint homefaq')+insights()
def replace_content(key,content):
 t,d,b,kind,private=pages[key]
 custom(key,t,d,content,kind,private)
replace_content('',homescreen())
replace_content('our-clients',client_wall().replace('<h2>Our valued clients</h2>','<h1>Our valued clients</h1>')+review_home())
replace_content('about-us',pages['about-us'][2]+numbers()+technology())
