def specialty():
 specs=[
 (0,'Web development','Company websites, online stores and landing pages built for mobile visitors.','#145eef','M4 13h40M9 9h1m4 0h1M19 21l-6 6 6 6m10-12 6 6-6 6m-3-14-4 16','M5 5h38v36H5z'),
 (1,'Mobile apps','Android and iOS apps for customers, field teams and everyday operations.','#743de2','M19 9h9m-7 30h5M33 18l1 5 5 1-5 1-1 5-1-5-5-1 5-1z','M15 4h17q4 0 4 4v32q0 4-4 4H15q-4 0-4-4V8q0-4 4-4z'),
 (2,'Custom software','CRM, ERP and SaaS platforms that fit the way your team works.','#008773','M4 23l20 10 20-10M4 32l20 10 20-10','M24 4 4 14l20 10 20-10z'),
 (3,'Web hosting','Hosting plans, website migration and server support for growing sites.','#007aae','M11 14h1m5 0h1m-7 20h1m5 0h1m11-20h7m-7 20h7','M8 6h32q3 0 3 3v10q0 3-3 3H8q-3 0-3-3V9q0-3 3-3zM8 26h32q3 0 3 3v10q0 3-3 3H8q-3 0-3-3V29q0-3 3-3z'),
 (9,'Digital marketing','Google Ads, Meta campaigns and SEO to reach people looking for your services.','#bc510d','M36 23h7m-8-8 5-5m-5 21 5 5M10 30l4 12h7l-4-12','M5 17h11l14-10v33L16 30H5zM16 17v13'),
 (6,'Product branding','Visual identities, packaging and launch materials for your next product.','#c12b73','M24 7v14m4 4a4 4 0 1 1-8 0 4 4 0 1 1 8 0M15 43h18','M24 4 8 27l8 11h16l8-11z')]
 cards=''
 for i,title,desc,color,line,shape in specs:
  cards+=a('services/'+slugs[i],f'''<div style="--paint:{color}"><svg aria-hidden="true" viewBox="0 0 48 48"><path d="{shape}"/><path d="{line}"/></svg><span aria-hidden="true">→</span></div><h3>{title}</h3><p>{desc}</p>''','specItem')
 return section('<div id="services">'+head('What we do','Our services',a('services','All services →','more'))+'<div class="specSet">'+cards+'</div></div>','vzSpecialties')
def highlights(works):
 art=['''<div class="lakeApp"><div>Pokhara<small>Phewa Lake</small></div><span>Today’s itinerary</span><small>Boat ride　 ·　 2 hours</small></div><div class="lakeTag">✓　Trip saved</div>''',
 '''<div class="artisan"><div>Valley Crafts <span>SHOP　　STORY</span></div><div><img src="/assets/nepal-handicrafts.jpg" loading="lazy" alt=""><div>Made in<br>Nepal.<small>Shop collection →</small></div></div></div>''',
 '''<div class="saleApp">Sales overview<b>NPR 84,250</b><svg viewBox="0 0 240 85" aria-hidden="true"><path d="M0 70H240M0 45H240M0 20H240" stroke="#e8ecfc"/><path pathLength="1" d="M0 76Q18 70 30 56T60 57T93 42T126 40T164 25T199 32T237 6" fill="none" stroke="#6040ea" stroke-width="4"/></svg><span>Sun　Mon　Tue　Wed　Thu　Fri　Sat</span></div><div class="saleTag">↗　Daily report</div>''']
 cards=''
 for i,(url,title,desc,*_) in enumerate(projectdata):
  cards+=a(url,f'''<div aria-hidden="true" class="folioArt art{i}">{art[i]}</div><div class="folioCopy"><small>{["Tourism","E-commerce","Retail"][i]} · Concept</small><h3>{title}</h3><p>{desc}</p><span>View case study →</span></div>''','case')
 return section('<div id="projects">'+head('Portfolio','Selected work',a('projects','All projects →','more'))+works+'<div class="grid">'+cards+'</div></div>','selection')
