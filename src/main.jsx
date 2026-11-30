import React,{lazy,Suspense,useEffect,useState} from 'react';
import {createRoot} from 'react-dom/client';
import {Alert,App as AntApp,Button,Card,ConfigProvider,Form,Input,Modal,Select,Space,Spin,Statistic,Table,Tag} from 'antd';
import azAZ from 'antd/locale/az_AZ';
import {AppstoreOutlined,DatabaseOutlined,ExperimentOutlined,FolderOpenOutlined,LogoutOutlined,PlusOutlined,ToolOutlined} from '@ant-design/icons';
import styled from 'styled-components';
import {api,colors,methods,number,statuses} from './api';
import styles from './shell.module.css';
import './styles.scss';

const TestEditor=lazy(()=>import('./TestEditor'));
const Analysis=lazy(()=>import('./Analysis'));
const TileGrid=styled.div`
  display:grid;grid-template-columns:repeat(auto-fit,minmax(165px,1fr));gap:14px;
  .ant-card{border-top:3px solid #16897d}
`;
const nav=[
  ['dashboard','İcmal',AppstoreOutlined],['projects','Layihələr',FolderOpenOutlined],
  ['boreholes','Quyular',DatabaseOutlined],['samples','Nümunələr',DatabaseOutlined],
  ['tests','Sınaqlar',ExperimentOutlined],['analysis','Qrafiklər',AppstoreOutlined],['equipment','Avadanlıq',ToolOutlined],
];
const catalogs={
  projects:{title:'Layihə',fields:[['name','Layihənin adı',true],['client','Sifarişçi'],['contractor','İcraçı'],['laboratory','Laboratoriya'],['address','Ünvan'],['contract','Müqavilə'],['engineer','Mühəndis'],['project_date','Tarix',false,'date']]},
  boreholes:{title:'Quyu',fields:[['project_id','Layihə',true,'select','projects'],['latitude','Enlik',false,'number'],['longitude','Uzunluq',false,'number']]},
  samples:{title:'Nümunə',fields:[['borehole_id','Quyu',true,'select','boreholes'],['depth_from','Başlanğıc (m)',true,'number'],['depth_to','Son (m)',true,'number'],['sample_type','Növ'],['description','Qrunt təsviri'],['sampled_at','Götürülmə tarixi',false,'date'],['received_at','Qəbul tarixi',false,'date']]},
  equipment:{title:'Avadanlıq',fields:[['name','Avadanlığın adı',true],['calibrated_at','Kalibrləmə tarixi',true,'date'],['valid_until','Etibarlılıq müddəti',true,'date']]},
};
const columns={
  projects:[['name','Layihə'],['client','Sifarişçi'],['laboratory','Laboratoriya']],
  boreholes:[['project_id','Layihə ID'],['latitude','Enlik'],['longitude','Uzunluq']],
  samples:[['project_name','Layihə'],['borehole_code','Quyu'],['depth_from','Başlanğıc (m)'],['depth_to','Son (m)']],
  equipment:[['name','Avadanlıq'],['calibrated_at','Kalibrləmə'],['valid_until','Etibarlıdır']],
};
const roles={admin:'Administrator',engineer:'Mühəndis',technician:'Laborant',viewer:'Müşahidəçi'};
const col=(dataIndex,title,render)=>({dataIndex,title,render:render??(value=>value??'—')});
const err=e=>e.message||'Əməliyyat tamamlanmadı.';

function Brand(){return <div className={styles.brand}><span className={styles.logo}><ExperimentOutlined/></span><span>Atterberg Lab Pro<small>Geotexniki laboratoriya</small></span></div>;}
function Login({onLogin,initialError}) {
  const [error,setError]=useState(initialError);
  const [busy,setBusy]=useState(false);
  async function submit(values){
    setBusy(true);setError('');
    try{await api('/session');onLogin((await api('/login',{method:'POST',body:values})).user);}
    catch(e){setError(err(e));}finally{setBusy(false);}
  }
  return <main className={styles.login}><Card className={styles.loginCard}>
    <Brand/><h1 style={{marginTop:22}}>Laboratoriyaya giriş</h1>
    <Form layout="vertical" onFinish={submit}>
      {error&&<Alert showIcon type="error" message={error} style={{marginBottom:16}}/>}
      <Form.Item label="E-poçt" name="email" rules={[{required:true,type:'email',message:'Düzgün e-poçt ünvanı yazın.'}]}><Input autoComplete="username" type="email"/></Form.Item>
      <Form.Item label="Parol" name="password" rules={[{required:true,message:'Parolu yazın.'}]}><Input.Password autoComplete="current-password" maxLength={128}/></Form.Item>
      <Button type="primary" htmlType="submit" loading={busy} block>Daxil ol</Button>
    </Form>
  </Card></main>;
}
function useLoad(path,refresh=0) {
  const [state,setState]=useState({loading:true});
  useEffect(()=>{
    let active=true;
    setState({loading:true});
    api(path).then(data=>{if(active)setState({data});},e=>{if(active)setState({error:err(e)});});
    return ()=>{active=false;};
  },[path,refresh]);
  return state;
}
function useOptions(collection) {
  const [options,setOptions]=useState([]);
  useEffect(()=>{
    let active=true;
    if(collection) api('/'+collection).then(result=>{if(active)setOptions(result.data);},()=>{if(active)setOptions([]);});
    return()=>{active=false;};
  },[collection]);
  function search(q){
    api('/'+collection+'?q='+encodeURIComponent(q)).then(result=>setOptions(result.data),()=>setOptions([]));
  }
  return [options,search];
}
function Lookup({value,onChange,collection,id,allowClear,initialLabel}) {
  const [items,search]=useOptions(collection);
  const [selected,setSelected]=useState(null);
  const options=items.map(i=>({value:i.id,label:i.code+(i.name?' · '+i.name:i.borehole_code?' · '+i.borehole_code:'')}));
  if (value != null && !options.some(option=>option.value===value)) options.unshift(selected?.value===value?selected:{value,label:initialLabel??'#'+value});
  return <Select id={id} value={value} onChange={(next,option)=>{setSelected(option);onChange(next);}} allowClear={allowClear}
    showSearch virtual={false} filterOption={false} onSearch={search} options={options} placeholder="Kod ilə axtar və seç" style={{width:'100%'}}/>;
}
function Catalog({page,user}) {
  const [query,setQuery]=useState('');
  const [current,setCurrent]=useState(1);
  const [refresh,setRefresh]=useState(0);
  const [open,setOpen]=useState(false);
  const [saveError,setSaveError]=useState('');
  const [busy,setBusy]=useState(false);
  const [form]=Form.useForm();
  const {message}=AntApp.useApp();
  const config=catalogs[page];
  const {data,error,loading}=useLoad('/'+page+'?page='+current+'&q='+encodeURIComponent(query),refresh);
  async function save(){
    try{
      const values=await form.validateFields();
      setBusy(true);setSaveError('');
      await api('/'+page,{method:'POST',body:values});
      setOpen(false);setCurrent(1);setRefresh(refresh+1);message.success('Qeyd yaradıldı.');
    }catch(e){if(e.message)setSaveError(err(e));}finally{setBusy(false);}
  }
  const write=page==='equipment'?user.role==='admin':user.role!=='viewer';
  return <Card className="stack">
    <div className="row" style={{marginBottom:16}}><Input.Search aria-label="Kod ilə axtar" placeholder="Kod ilə axtar" allowClear onSearch={value=>{setCurrent(1);setQuery(value);}} style={{maxWidth:320}}/><span className="spacer"/>
      {write&&<Button type="primary" icon={<PlusOutlined/>} onClick={()=>{form.resetFields();setSaveError('');setOpen(true);}}>Yeni qeyd</Button>}
    </div>
    {error&&<Alert showIcon type="error" message={error}/>}
    <Table rowKey="id" loading={loading} dataSource={data?.data??[]} columns={[col('code','Kod'),...columns[page].map(([key,title])=>col(key,title))]}
      pagination={{current,pageSize:30,total:data?.total,showSizeChanger:false,onChange:setCurrent}}/>
    <Modal title={config.title+' əlavə et'} open={open} onCancel={()=>setOpen(false)} onOk={save} okText="Saxla" cancelText="Ləğv et" confirmLoading={busy} forceRender>
      <Form layout="vertical" form={form}>
        {saveError&&<Alert showIcon type="error" message={saveError}/>}
        <Form.Item name="code" label="Kod" rules={[{required:true,message:'Kod daxil edin.'}]}><Input maxLength={50}/></Form.Item>
        {config.fields.map(([key,label,required,type,collection])=><Form.Item key={key} name={key} label={label} rules={required?[{required:true,message:label+' sahəsini doldurun.'}]:[]}>
          {type==='select'?<Lookup collection={collection}/>:<Input type={type==='number'?'text':type??'text'} inputMode={type==='number'?'decimal':undefined} maxLength={key==='description'?4000:255} onBlur={type==='number'?e=>form.setFieldValue(key,e.target.value.replace(',','.')):undefined}/>}
        </Form.Item>)}
      </Form>
    </Modal>
  </Card>;
}
function Dashboard({openTests}) {
  const {data,loading,error}=useLoad('/dashboard');
  return <>
    <TileGrid>{[['projects','Layihələr'],['samples','Nümunələr'],['pending','Gözləyən sınaqlar'],['completed','Yoxlanmış sınaqlar']].map(([key,title])=>
      <Card key={key} loading={loading}><Statistic title={title} value={data?.[key]??'—'}/></Card>)}</TileGrid>
    {error&&<Alert type="error" showIcon message={error}/>}
    <Card title="Son sınaqlar" extra={<Button onClick={()=>openTests()}>Bütün sınaqlar</Button>}><RecentTests openTests={openTests}/></Card>
    <Alert type="info" showIcon message="Normativ profil təsdiqi gözlənilir" description="Daxili hesablamalar və qaralama protokolları laboratoriya yoxlaması üçün əlçatandır."/>
  </>;
}
const testColumns=[
  col('sample_code','Nümunə'),col('borehole_code','Quyu'),col('method','Metod',v=>methods[v]),
  {...col('result','LL (%)',v=>number(v?.LL)),key:'ll'}, {...col('result','PI (%)',v=>number(v?.PI)),key:'pi'},
  col('status','Status',v=><Tag color={colors[v]}>{statuses[v]}</Tag>),
  col('tested_at','Tarix'),
];
function RecentTests({openTests}) {
  const {data,loading,error}=useLoad('/tests');
  if(error)return <Alert type="error" message={error}/>;
  return <Table rowKey="id" loading={loading} columns={[...testColumns,{title:'',render:(_,item)=><Button onClick={()=>openTests(item)}>Aç</Button>}]} pagination={false} dataSource={data?.data.slice(0,5)??[]}/>;
}
function TestList({user,initialItem}) {
  const [item,setItem]=useState(initialItem??null);
  const [editor,setEditor]=useState(Boolean(initialItem));
  const [query,setQuery]=useState('');
  const [status,setStatus]=useState('');
  const [method,setMethod]=useState('');
  const [current,setCurrent]=useState(1);
  const [refresh,setRefresh]=useState(0);
  const [action,setAction]=useState('');
  const [reason,setReason]=useState('');
  const [error,setError]=useState('');
  const [busy,setBusy]=useState(false);
  const [auditOpen,setAuditOpen]=useState(false);
  const {message}=AntApp.useApp();
  const list=useLoad('/tests?'+new URLSearchParams({page:current,q:query,status,method}),refresh);
  const readOnly=user.role==='viewer'||['reviewed','approved'].includes(item?.status);
  const reviewRole=['admin','engineer'].includes(user.role)&&user.id!==item?.created_by;
  function close(){setEditor(false);setItem(null);setError('');}
  function changed(saved){setItem({...saved,sample_code:saved.sample_code??item?.sample_code});setRefresh(refresh+1);message.success('Sınaq saxlanıldı.');}
  async function transition(){
    if(!reason.trim()){setError('Səbəb daxil edin.');return;}
    setBusy(true);setError('');
    try{changed(await api('/tests/'+item.id+'/'+action,{method:'POST',body:{version:item.version,reason}}));setAction('');}
    catch(e){setError(err(e));}finally{setBusy(false);}
  }
  if(editor)return <>
    {item&&<Card size="small"><div className="row">
      <Tag color={colors[item.status]}>{statuses[item.status]}</Tag>
      <Button onClick={()=>setAuditOpen(true)}>Audit</Button>
      <span className="spacer"/>
      <Space wrap>{['pdf','excel','csv','json'].map(f=><Button key={f} href={'/api/reports/'+item.id+'/'+f}>{f==='excel'?'XLSX':f.toUpperCase()}</Button>)}</Space>
      {[[reviewRole&&item.status==='calculated','review','Yoxla'],[reviewRole&&item.status==='reviewed','approve','Daxili təsdiq'],[user.role!=='viewer'&&['reviewed','approved'].includes(item.status),'revise','Yeni reviziya']].filter(([visible])=>visible).map(([,code,label])=><Button key={code} onClick={()=>{setAction(code);setReason('');setError('');}}>{label}</Button>)}
    </div></Card>}
    <Suspense fallback={<Spin/>}><TestEditor key={item?item.id+'-'+item.version:'new'} {...{item,Lookup,readOnly,onSaved:changed,onCancel:close}}/></Suspense>
    <Modal title="Dəyişiklik səbəbi" open={Boolean(action)} onOk={transition} onCancel={()=>setAction('')} confirmLoading={busy} okText="Təsdiqlə" cancelText="Ləğv et">
      {error&&<Alert type="error" showIcon message={error}/>}<Input.TextArea aria-label="Dəyişiklik səbəbi" value={reason} onChange={e=>setReason(e.target.value)} maxLength={500}/>
    </Modal>
    <Modal title="Audit tarixçəsi" open={auditOpen} onCancel={()=>setAuditOpen(false)} footer={null}>{auditOpen&&<Audit id={item.id}/>}</Modal>
  </>;
  return <Card><div className="row" style={{marginBottom:16}}>
    <Input.Search aria-label="Nümunə kodu ilə axtar" placeholder="Nümunə kodu ilə axtar" onSearch={value=>{setCurrent(1);setQuery(value);}} allowClear style={{maxWidth:270}}/>
    <Select aria-label="Status filtri" placeholder="Status" allowClear style={{width:150}} onChange={value=>{setCurrent(1);setStatus(value??'');}} options={Object.entries(statuses).map(([value,label])=>({value,label}))}/>
    <Select aria-label="Metod filtri" placeholder="Metod" allowClear style={{width:180}} onChange={value=>{setCurrent(1);setMethod(value??'');}} options={Object.entries(methods).map(([value,label])=>({value,label}))}/>
    <span className="spacer"/>{user.role!=='viewer'&&<Button type="primary" icon={<PlusOutlined/>} onClick={()=>setEditor(true)}>Yeni sınaq</Button>}
  </div>
  {list.error&&<Alert type="error" showIcon message={list.error}/>}
  <Table rowKey="id" loading={list.loading} dataSource={list.data?.data??[]} columns={[...testColumns,{title:'',render:(_,row)=><Button onClick={()=>{setItem(row);setEditor(true);}}>Aç</Button>}]}
    pagination={{current,pageSize:30,total:list.data?.total,showSizeChanger:false,onChange:setCurrent}}/>
  </Card>;
}
function Audit({id}) {
  const {data,loading,error}=useLoad('/tests/'+id+'/audit');
  if(error)return <Alert type="error" message={error}/>;
  const actions={create:'Yaradıldı',update:'Yeniləndi',review:'Yoxlanıldı',approve:'Təsdiqləndi',revise:'Yeni reviziya'};
  return <Table loading={loading} pagination={false} rowKey="id" dataSource={data?.data??[]} columns={[col('action','Əməliyyat',v=>actions[v]),col('user_name','İstifadəçi'),col('reason','Səbəb'),col('created_at','Vaxt')]}/>;
}
function Workspace({user,onLogout}) {
  const [page,setPage]=useState('dashboard');
  const [selected,setSelected]=useState(null);
  const {message}=AntApp.useApp();
  const go=(next,item=null)=>{setSelected(item);setPage(next);};
  async function logout(){try{await api('/logout',{method:'POST'});onLogout();}catch(e){message.error(err(e));}}
  const label=nav.find(([key])=>key===page)[1];
  return <div className={styles.shell}>
    <aside className={styles.sidebar}><Brand/><nav className={styles.nav} aria-label="Əsas menyu">{nav.map(([key,title,Icon])=><button type="button" key={key} aria-current={key===page?'page':undefined} onClick={()=>go(key)}><Icon aria-hidden="true"/>{title}</button>)}</nav><div className={styles.foot}>Laboratoriya iş sahəsi</div></aside>
    <div className={styles.main}>
      <header className={styles.top}><strong>İş sahəsi</strong><span className="spacer"/><span>{user.name}</span><Tag color="cyan">{roles[user.role]}</Tag><Button icon={<LogoutOutlined/>} onClick={logout}>Çıxış</Button></header>
      <main className={styles.content}><div className={styles.heading}><h1>{label}</h1>{page==='dashboard'&&<p className="muted">Layihələri, nümunələri və sınaqların vəziyyətini izləyin.</p>}</div>
        {page==='dashboard'?<Dashboard openTests={item=>go('tests',item??null)}/>:page==='tests'?<TestList key={selected?.id??'list'} initialItem={selected} user={user}/>:page==='analysis'?<Suspense fallback={<Spin/>}><Analysis useLoad={useLoad} Lookup={Lookup}/></Suspense>:<Catalog key={page} page={page} user={user}/>}
      </main>
    </div>
  </div>;
}
function Root(){
  const [user,setUser]=useState(undefined);
  const [error,setError]=useState('');
  useEffect(()=>{api('/session').then(s=>setUser(s.user),e=>{setError(err(e));setUser(null);});},[]);
  if(user===undefined)return <main className={styles.login}><Spin size="large" aria-label="Yüklənir"/></main>;
  return user?<Workspace user={user} onLogout={()=>setUser(null)}/>:<Login initialError={error} onLogin={next=>{setError('');setUser(next);}}/>;
}
createRoot(document.getElementById('root')).render(<ConfigProvider locale={azAZ} theme={{token:{colorPrimary:'#087e72',borderRadius:9,fontFamily:'Inter, Segoe UI, sans-serif',fontSize:15}}}><AntApp><Root/></AntApp></ConfigProvider>);
