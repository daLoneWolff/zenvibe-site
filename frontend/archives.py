from urllib.parse import quote
catsblog=['Web design','Commerce','Software','Web design']
topics=[['Travel','Enquiries'],['E-commerce','Photography'],['Billing','Operations'],['Mobile','UX']]
pictures=photos+['kathmandu-team.jpg']
def intro(label,title,subtitle,metrics=''):
 return f'<div class="arc-head"><div class="wrap">{a("","Home")}<span> / </span>{label}<h1>{title}</h1><p>{subtitle}</p>{metrics}</div></div>'
def findbox(project=False):
 label='Search projects, categories or tools' if project else 'Search articles'
 return f'<label class="lookup">{icon(10)}<input aria-label="{label}" placeholder="{label}" type="search" id="lookup"></label>'
def sidecard(title,content):
 return f'<div class="widget"><h2>{title}</h2>{content}</div>'
def panel(exclude=-1):
 recent=''.join(a(url,image(pictures[i])+f'<span>{title}<small>{catsblog[i]}</small></span>','recent') for i,(url,title,_,_) in enumerate(entries) if i!=exclude)
 catlinks=''.join(f'<a class="catlink" href="/blog/?category={quote(c)}">{c}<span>{catsblog.count(c)}</span></a>' for c in dict.fromkeys(catsblog))
 tags=''.join(f'<a href="/blog/?tag={quote(t)}">{t}</a>' for pair in topics for t in pair)
 return sidecard('Recent posts',recent)+sidecard('Categories',catlinks)+sidecard('Tags','<div class="tagset">'+tags+'</div>')
def categories(cats,label):
 return '<div class="choice">'+''.join(f'<button data-choice="{c}" aria-pressed="{"false" if c else "true"}">{c or label} <span>{cats.count(c) if c else len(cats)}</span></button>' for c in ['',*dict.fromkeys(cats)])+'</div>'
def resultbar():
 return '<div class="resultbar"><span role="status"></span><button hidden>Clear filters</button></div>'
def blogviews():
 cards=''
 for i,(url,title,desc,parts) in enumerate(entries):
  category=catsblog[i]
  pic=image(pictures[i]).replace('loading="lazy"','loading="eager"') if i<2 else image(pictures[i])
  meta='<div class="metadata">Vibezen Editorial <span>1 min read</span></div>'
  cards+=f'<a class="postcard" data-category="{category}" data-keywords="{" ".join(topics[i])}" data-tags="{",".join(topics[i])}" href="/{url}/">{pic}<div><small class="label">{category}</small><h2>{title}</h2>{meta}<p>{desc}</p><b>Read more</b></div></a>'
  article=f'<article class="longread"><div class="featurepic">{pic}<span>{category} · 1 min read</span></div><h1>{title}</h1><div class="author">{image("vibezen-mark.svg")}<strong>Vibezen Editorial</strong><button class="copyurl">Copy link</button></div><p class="lead">{desc}</p>'
  tasks=[['Trip length and walking hours','Daily route and overnight stops','Group size and travel dates'],['Dimensions and materials','Photos of real variations','Delivery area and estimated arrival'],['A test invoice and partial payment','A second user who can check the balance','A matching export of opening balances'],['A clear primary action','A short form with readable labels','A complete test on a small phone']][i]
  article+=''.join(f'<h2>{h}</h2><p>{para}</p>' for h,para in parts)+f'<div class="take"><h2>Quick checklist</h2>{checklist(tasks)}</div></article>'
  crumb='<div class="trail"><div class="wrap">'+a('','Home')+' / '+a('blog','Blog')+' / '+category+'</div></div>'
  custom(url,title,desc,crumb+section('<div class="columns singleblog">'+article+'<aside class="railbox">'+sidecard('Search articles',findbox())+panel(i)+'</aside></div>','arcarea'),'BlogPosting')
 lead=intro('Blog','Vibezen Blog','Practical guides to websites, online stores and business software.')
 layout=f'<div class="columns"><div class="postlist">{resultbar()}<div class="postgrid listing">{cards}</div></div><div class="searchwidget">{sidecard("Search articles",findbox())}</div><aside class="railbox">{panel()}</aside></div>'
 custom('blog','Blog','Explore practical web design, e-commerce and software guides from Vibezen Technology.',lead+section(categories(catsblog,'All posts')+layout,'arcarea blogindex'),'Blog')
def portfolio():
 cats=['Travel & tourism','E-commerce','Retail']
 cards=''
 for i,(url,title,desc,industry,challenge,idea,tags) in enumerate(projectdata):
  tools=[['Figma','React Native','Maps'],['Figma','WooCommerce','WordPress'],['React','Django','PostgreSQL']][i]
  target=['Travel operators','Artisans and shops','Multi-branch retailers'][i]
  goals=[['Time to find a suitable activity','Completed trip enquiries'],['Time to choose a variant','Enquiries with complete details'],['Time to reconcile branch totals','Unresolved invoices at closing']][i]
  visual=f'<div class="identity id{i}">{icon([3,5,4][i])}<strong>{["Phewa","Valley Crafts","Daily Sales"][i]}</strong></div>'
  cards+=f'<a class="folio" data-title="{title}" data-category="{cats[i]}" data-keywords="{" ".join(tools+tags)}" href="/{url}/"><div class="brandframe"><small>{"Featured concept" if i==0 else "Concept"}</small>{visual}</div><div class="folio-text"><small class="label">{cats[i]}</small><h2>{title}</h2><p>{desc}</p><b>View case study</b></div></a>'
  info=''.join(f'<div><dt>{key}</dt><dd>{val}</dd></div>' for key,val in [('Category',cats[i]),('Audience',target),('Status','Design concept')])
  sidebar=sidecard('Project details','<dl>'+info+'</dl>'+a('projects','All projects','btn'))+sidecard('Proposed technology','<div class="tagset">'+''.join('<span>'+t+'</span>' for t in tools)+'</div>')+sidecard('What to measure',checklist(goals))+'<div class="pitch"><h3>Planning a similar project?</h3>'+contact(slugs[[1,0,2][i]],'Start a project')+'</div>'
  content=mock(i)+f'<div class="brief"><h2>Project overview</h2><p>{desc} This concept explores a workflow for {target.lower()}.</p><h2>Challenge</h2><p>{challenge}</p><h2>Proposed solution</h2><p>{idea}</p><h2>Design priorities</h2>{checklist(tags)}</div>'
  top=intro(a('projects','Projects'),title,cats[i]+' · Design concept')
  custom(url,title,desc,top+section(f'<div class="columns casepage"><div>{content}</div><aside class="railbox">{sidebar}</aside></div>','arcarea')+section('<h2>Other concepts</h2><div class="related">'+''.join(x for j,x in enumerate(projectrows) if j!=i)+'</div>','tint'),hidden=True)
 fan=''.join(f'<a href="/{row[0]}/" aria-label="{row[1]}"><img alt="" src="/assets/{pic}.jpg"><span>{label} ↗</span></a>' for row,pic,label in zip(projectdata,['pokhara','nepal-handicrafts','kathmandu-market'],['Travel','Crafts','Retail']))
 top=section('<div class="folioLead"><div><a class="label" href="/">Home</a> &nbsp; / &nbsp; Projects<h1>Selected <span>work.</span></h1><p>Explore our design concepts for travel, online stores and retail teams in Nepal.</p></div><div class="folioFan">'+fan+'</div></div>','folioIntro')
 controls='<div class="projecttools">'+findbox(True)+'<select aria-label="Sort projects" id="ordering"><option value="0">Featured first</option><option value="1">Name A–Z</option><option value="-1">Name Z–A</option></select></div>'
 custom('projects','Projects','Browse Vibezen design concepts for travel, commerce and retail.',top+section(controls+categories(cats,'All projects')+resultbar()+'<div class="foliogrid listing">'+cards+'</div>','arcarea workindex'),hidden=True)
blogviews()
portfolio()
