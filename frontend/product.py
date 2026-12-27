def example_data(i):
 demo=['''<div class="pxTabs" id="stages"><button>Foundation</button><button aria-pressed="true">Structure</button><button>Finishing</button></div>
 <div class="pxChart" aria-live="polite"><svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="52"/><circle id="arc" cx="60" cy="60" r="52" pathLength="100" stroke-dasharray="74 100"/></svg><b id="pct">74%</b><div><small>Recorded cost</small><strong id="cost">NPR 888,000</strong><small id="budget">of NPR 1,200,000 estimated</small></div></div><div class="pxNote"><small>Next milestone</small><b id="task">Inspect the third-floor slab</b></div>''',
 '''<div id="items">'''+''.join(f'<div><span><b>{n}</b><small>NPR {p} each</small></span><div><button aria-label="Remove one {n}">−</button><b>{q}</b><button aria-label="Add one {n}">+</button></div></div>' for n,p,q in [('Notebook',750,2),('Pen',100,1)])+'''</div><div class="pxLine"><label for="paid">Amount paid (NPR)</label><input id="paid" type="number" step="1" min="0" value="500"></div><div class="pxNote" aria-live="polite"><small id="total">Total · NPR 1,600</small><b id="due">Balance · NPR 1,100</b></div>''',
 '''<div class="pxChat" aria-live="polite"><b>Which software do I need?</b><span>For invoices, try billing software. For site updates and budgets, choose construction management.</span></div><div id="prompts"><button>Which software do I need?</button><button>Can I see prices?</button><button>Talk to a person</button></div>'''][i]
 cost=[4999,999,2999][i]
 return demo,cost
def product(i,slug,name,who,feats):
 title,accent,copy,tool,hint,scope,ask=[
 ('Track every','build phase.','Follow site progress, check costs against your estimate and see which milestone needs attention next.','Baneshwor Heights','Select a phase to inspect the site report.','active sites and supervisors','Bring a sample project schedule. We’ll walk through a site update and compare it with your budget.'),
 ('Turn a sale into','a clear invoice.','Build an itemised bill in Nepali rupees, record a payment and see the balance your customer still owes.','Invoice #1048','Adjust quantities, then record a payment.','monthly invoices and users','Bring a typical order without customer details. We’ll create the invoice and show how to follow up on a balance.'),
 ('Give customers','a faster answer.','Answer routine questions, guide visitors to the right service and bring your team into the conversation when it matters.','Vibezen assistant','Choose a question to try a scripted conversation.','questions and support channels','Bring three common customer questions. We’ll map out useful answers and decide when a person should take over.')
 ][i]
 demo,cost=example_data(i)
 cards=''.join(f'<div>{icon(k+[0,3,6][i])}<h3>{t}</h3><p>{d}</p></div>' for k,(t,d) in enumerate(feats))
 return f'''<div class="px px{i}">
 <section class="pxHero"><div class="wrap pxGrid"><div><a class="pxLabel" href="/our-solutions/">Our solutions &nbsp; / &nbsp; {name}</a><h1>{title} <span>{accent}</span></h1><p>{copy}</p><div class="pair"><a class="btn" href="#request">Request a demo</a><a href="#pricing">View pricing ↓</a></div></div>
 <div class="pxStage" id="px-preview"><div class="pxPanel"><div class="pxLine"><strong>{tool}</strong><small>● &nbsp;Sample data</small></div>{demo}</div><div class="pxHint">{hint}</div></div></div></section>
 <section id="features"><div class="wrap"><div class="pxLabel">Features for {who.lower()}</div><h2>{["From site report to handover","From the first item to the final payment","From a question to a conversation"][i]}</h2><div class="pxCards">{cards}</div></div></section>
 <section id="pricing"><div class="wrap pxGrid"><div><div class="pxLabel">Pricing</div><h2>Plan your budget</h2><p>Tell us about your {scope}. We’ll confirm your setup, integrations and final price in a written quote.</p>{enquiry(slug,True)}</div><div class="pxPrice" data-cost="{cost}"><div class="pxLabel">Sample price · Preview only</div><div class="pxTabs"><button aria-pressed="true">Monthly</button><button aria-pressed="false">Annual estimate</button></div><strong aria-live="polite">NPR {cost:,} <small>/ month</small></strong>{checklist(t for t,d in feats)}<a class="btn" href="#request">Request a demo</a></div></div></section>
 <section id="request"><div class="wrap pxGrid"><div><div class="pxLabel">{name}</div><h2>Request a demo</h2><p>{ask}</p><a href="tel:+9779746230853">+977 9746230853</a></div>
 <form><input type="hidden" name="phone"><select hidden id="topic"><option value="{slug}">{name} demo</option></select><label>Full name<input name="person" autocomplete="name" required maxlength="80"></label><label>Work email<input type="email" name="email" autocomplete="email" required maxlength="150"></label><label>What would you like to see?<textarea name="message" rows="3" maxlength="600" placeholder="Include a convenient time for your demo"></textarea></label><button class="btn">Prepare demo email</button><small>Send the draft from your email app to info@vibezentechnology.com. <a href="/privacy-policy/">Privacy Policy</a></small></form></div></section></div>'''

def home_solutions():
 panels=''
 for i,(slug,title,desc,*_) in enumerate(solutions):
  demo,cost=example_data(i)
  if i==0:
   demo='<select id="sitePhase" aria-label="Construction phase"><option>Foundation</option><option selected>Structure</option><option>Finishing</option></select>'+demo[demo.index('<div class="pxChart"'):]
  hint=['Select a phase to check site costs.','Edit quantities and record a payment.','Choose a question for a scripted reply.'][i]
  base='/our-solutions/'+slug+'/'
  panels+=f'''<article class="tryCard"><h3>{icon([6,7,8][i])}<a href="{base}">{title}</a></h3>
  <p>{hint}</p><div class="pxPanel">{demo}</div>
  <a class="tryPrice" href="{base}#pricing">Sample price · NPR {cost:,} / month →</a>
  <div class="tryLinks"><a class="btn" href="{base}#request">Request a demo</a><a href="{base}#features">Features →</a></div></article>'''
 return section('<div id="solutions">'+head('Business software','Our Solutions',a('our-solutions','All solutions →','more'))+'<div class="trySet">'+panels+'</div></div>','homeTrials')
