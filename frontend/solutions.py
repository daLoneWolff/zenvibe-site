def solution_hub():
 switches=''
 panels=''
 for i,(slug,name,desc,who,hint,phases) in enumerate(solutions):
  switches+=f'<button aria-pressed="{str(i==0).lower()}" aria-controls="sample{i}">{icon(i+6)}{["Construction","Billing","AI assistant"][i]}</button>'
  panels+=f'<div class="sample" id="sample{i}" {"" if i==0 else "hidden"}><div class="sampletext"><small class="label">{who}</small><h2>{name}</h2><p>{desc}</p><div class="pair">{a("our-solutions/"+slug,"View features","btn")}{enquiry(slug).replace("class=\"btn\"","class=\"more\"")}</div></div>{examples[i].replace("<output>","<output aria-live=\"polite\">")}</div>'
 lead='<div class="hubhead"><div class="label">Business software</div><h1>Our Solutions</h1><p>Try a site progress tracker, calculate an invoice or preview a customer conversation.</p></div>'
 hero=section(lead+'<div class="chooser" role="group" aria-label="Preview a solution">'+switches+'</div>'+panels,'hub')
 compare=section(head('Features and pricing','Compare solutions')+grid(sol),'offers compare')
 faq=section('<div class="ask"><div>'+head('Before your demo','Common questions')+a('contact-us','Talk to our team','more')+'</div><div>'+fold([('Are the prices final?','The monthly amounts are sample prices in NPR. Request a quote for your users, setup and integrations.'),('Can I try a solution with my own workflow?','Choose Request a demo and describe the task you want to try. Use an example without confidential information.'),('What if I need a different feature?','Share the task, the people involved and your existing tools. We can discuss whether a custom module or a separate application fits.')])+'</div></div>','tint')
 custom('our-solutions','Our Solutions','Compare construction management, billing and AI software for businesses in Nepal. Try interactive examples and request a demo.',hero+compare+faq)
solution_hub()
