function dashboardTrend(){
 const row=document.querySelector('main .grid'),root=document.createElement('section')
 root.id='kf-trend'
 row.after(root)
 const source=document.querySelector('#trend-data'),end=source.dataset.end,rows=JSON.parse(source.textContent)
 const date=new Date(end+'T12:00:00'), D=(delta)=>new Date(date.getFullYear(),date.getMonth(),date.getDate()+delta)
 const format=(d,opts)=>d.toLocaleDateString('id-ID',opts),short=d=>format(d,{day:'numeric',month:'short'}),rup=v=>'Rp '+v.toLocaleString('id-ID')
 const day=d=>{
   const key=[d.getFullYear(),String(d.getMonth()+1).padStart(2,'0'),String(d.getDate()).padStart(2,'0')].join('-')
   return {d,b:0,r:0,...rows[key]}
 }
 const sum=(list,k)=>list.reduce((t,x)=>t+x[k],0)
 const month=i=>{
   const d=new Date(date.getFullYear(),date.getMonth()+i,1),end=i===0?date.getDate():new Date(d.getFullYear(),d.getMonth()+1,0).getDate()
   const days=Array.from({length:end},(_,j)=>day(new Date(d.getFullYear(),d.getMonth(),j+1,12)))
   return {d,b:sum(days,'b'),r:sum(days,'r')}
 }
 root.innerHTML='<header><div><h2>Tren reservasi</h2><small></small></div><nav aria-label="Periode grafik">'+[7,30,12].map(n=>'<button type="button" data-n="'+n+'">'+n+(n===12?' bulan':' hari')+'</button>').join('')+'</nav></header><div class="plots"><article></article><article></article></div>'
 const cards=[...root.querySelectorAll('article')]
 let n=7,active=6
 function draw(){
 const monthly=n===12,data=Array.from({length:n},(_,i)=>monthly?month(i-n+1):day(D(i-n+1)))
 root.querySelectorAll('button').forEach(el=>el.setAttribute('aria-pressed',+el.dataset.n===n))
 root.querySelector('small').textContent='Tanggal main · '+short(data[0].d)+(data[0].d.getFullYear()===date.getFullYear()?'':' '+data[0].d.getFullYear())+' – '+short(date)+' '+date.getFullYear()
 const label=i=>format(data[i].d,monthly?{month:'long',year:'numeric'}:{weekday:'short',day:'numeric',month:'short'})
 function select(i){
  active=i
  cards.forEach((card,j)=>{
   card.querySelector('.active')?.classList.remove('active')
   card.querySelector('[data-i="'+i+'"]').classList.add('active')
   card.querySelector('output').textContent=label(i)+' · '+(j?data[i].b+' booking':rup(data[i].r))
  })
 }
 cards.forEach((card,j)=>{
  const k=j?'b':'r',val=v=>j?v+' booking':rup(v),title=j?'Jumlah booking':'Pendapatan sewa'
  card.innerHTML='<h3>'+title+'</h3><strong>'+val(sum(data,k))+'</strong><small>'+(j?'Reservasi berdasarkan tanggal main':'Sewa terkonfirmasi dalam rupiah')+'</small><svg></svg><output></output>'
  const svg=card.querySelector('svg'),width=svg.getBoundingClientRect().width,L=j?30:47,W=width-L-6,H=142,step=W/n
  const unit=j?(monthly?25:1):monthly?5000000:250000,top=Math.max(1,Math.ceil(Math.max(...data.map(d=>d[k]))/(4*unit)))*4*unit
  const x=i=>L+(i+.5)*step,y=i=>154-H*data[i][k]/top
  let content=''
  for(let t=0;t<=4;t++){
    const v=t*top/4,py=154-H*t/4,txt=j||!v?v:(v/1e6).toLocaleString('id-ID')+' jt'
    content+='<path d="M'+L+' '+py+'h'+W+'" stroke="#d8e4df" stroke-dasharray="4 4"/><text x="'+(L-7)+'" y="'+(py+3)+'" text-anchor="end">'+txt+'</text>'
  }
  if(!sum(data,k))card.querySelector('small').textContent=j?'Belum ada booking pada periode ini':'Belum ada pendapatan pada periode ini'
  if(!j){
   const line=data.map((_,i)=>(i?'L':'M')+x(i)+' '+y(i)).join(' ')
   content+='<defs><linearGradient id="kf-fade" x2="0" y2="1"><stop stop-color="#149886" stop-opacity=".36"/><stop offset="1" stop-color="#149886" stop-opacity=".02"/></linearGradient></defs><path d="'+line+'V154H'+x(0)+'Z" fill="url(#kf-fade)"/><path d="'+line+'" stroke="#00796d" fill="none" stroke-width="3" stroke-linejoin="round"/>'
  }
  data.forEach((d,i)=>{
    const a=x(i),b=y(i),bw=Math.min(36,step*.65)
    if(j)content+='<rect x="'+(a-bw/2)+'" y="'+b+'" width="'+bw+'" height="'+(154-b)+'" rx="'+Math.min(6,bw/3)+'" fill="#004643"/>'
    else if(n!==30)content+='<circle cx="'+a+'" cy="'+b+'" r="4" fill="#fff" stroke="#00796d" stroke-width="2"/>'
    if(i%(n===30?5:monthly&&step<31?2:1)===0){
     const text=monthly?format(d.d,{month:'short'}):n===7?format(d.d,{weekday:'short'}):d.d.getDate()
     content+='<text x="'+a+'" y="177" text-anchor="middle">'+text+'</text>'
    }
    content+='<g tabindex="0" role="img" aria-label="'+label(i)+' '+val(d[k])+'" data-i="'+i+'"><g class="hot">'+(j?'<rect x="'+(a-bw/2)+'" y="'+b+'" width="'+bw+'" height="'+(154-b)+'" rx="'+Math.min(6,bw/3)+'" fill="#39a992"/>':'<path d="M'+a+' '+b+'V154" stroke="#00796d" stroke-dasharray="3 3"/><circle cx="'+a+'" cy="'+b+'" r="6" fill="#004643" stroke="white" stroke-width="2"/>')+'</g><rect x="'+(a-step/2)+'" y="0" width="'+step+'" height="184" fill="transparent"/></g>'
  })
  svg.innerHTML=content
  svg.querySelectorAll('[data-i]').forEach(g=>g.onpointerenter=g.onfocus=g.onclick=()=>select(+g.dataset.i))
 })
 select(active)
 }
 root.querySelectorAll('button').forEach(el=>el.onclick=()=>{n=+el.dataset.n;active=n-1;draw()})
 draw()
 const observer=new ResizeObserver(()=>{if(!root.isConnected)observer.disconnect();else draw()})
 observer.observe(root.querySelector('.plots'))
}

dashboardTrend();