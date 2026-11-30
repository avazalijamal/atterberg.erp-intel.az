import React, {useRef,useState} from 'react';
import {Alert,Button,Card,Collapse,Form,Input,InputNumber,Select,Space} from 'antd';
import {PlusOutlined,DeleteOutlined,ExperimentOutlined} from '@ant-design/icons';
import Chart from './Chart';
import {api,methods,number,today} from './api';

const demo = {
  method:'cone80',natural:28,clay:25,
  ll:[12,16,20,24,28].map((x,i)=>({x,m0:10,m1:36.4+0.8*i,m2:30,cup:'C0'+(i+1)})),
  pl:[{m0:10,m1:34.2,m2:30,cup:'P01'},{m0:10,m1:34.6,m2:30,cup:'P02'}],
};
const parser = value => (value ?? '').replace(',','.');
function MassInput({path,label}) {
  return <Form.Item name={path} label={label}><InputNumber aria-label={label} parser={parser} style={{width:'100%'}}/></Form.Item>;
}
function Rows({name,ll,method,form,disabled,onError}) {
  const [previous,setPrevious]=useState(null);
  const headers = [...(ll?[[ 'x',method?.startsWith('cone')?'Batma (mm)':'Zərbə sayı']]:[]),['m0','Boş M₀ (g)'],['m1','Nəm M₁ (g)'],['m2','Quru M₂ (g)']];
  function paste(event) {
    const clipboard = event.clipboardData.getData('text');
    if (!clipboard.includes('\t') || disabled) return;
    event.preventDefault();
    const rows = clipboard.trim().split(/\r?\n/).map(line=>line.split('\t').map(cell=>cell.trim().replace(',','.')));
    if (rows.length > 50 || rows.some(row=>row.length!==headers.length || row.some(cell=>!cell || !Number.isFinite(Number(cell))))) {
      onError('Excel cədvəlində sütun sırası və rəqəmləri yoxlayın. Maksimum 50 sətir qəbul edilir.'); return;
    }
    setPrevious(form.getFieldValue(name)??[]);
    form.setFieldValue(name,rows.map(row=>Object.fromEntries(headers.map(([key],i)=>[key,Number(row[i])]))));
  }
  function moveFocus(event) {
    if (event.key!=='Enter' || !event.target.matches('.measure input')) return;
    event.preventDefault();
    const inputs=[...event.currentTarget.querySelectorAll('.measure input:not(:disabled)')];
    inputs[inputs.indexOf(event.target)+1]?.focus();
  }
  return <div className="measurementBlock" onPaste={paste} onKeyDown={moveFocus}>
    <Form.List name={name}>{(fields,{add,remove})=> <>
      <div className="stack">
        {fields.map(({key,name:index})=><Card key={key} size="small" title={'Ölçmə '+(index+1)} extra={<Button disabled={disabled} aria-label={'Ölçmə '+(index+1)+' sil'} type="text" danger icon={<DeleteOutlined/>} onClick={()=>remove(index)}/>}>
          <div className={'measure '+(ll?'ll':'')}>{headers.map(([key,label])=><MassInput key={key} path={[index,key]} label={label}/>)}</div>
          <Collapse ghost size="small" items={[{key:'meta',label:'Qab və müşahidə',children:<div className="row">
            <Form.Item name={[index,'cup']} label="Qab kodu"><Input maxLength={50}/></Form.Item>
            {ll && <><Form.Item name={[index,'excluded']} label="Xaric et"><Select allowClear options={[{value:true,label:'Bəli'}]}/></Form.Item>
            <Form.Item name={[index,'reason']} label="Səbəb"><Input maxLength={500}/></Form.Item></>}
          </div>}]}/>
        </Card>)}
      </div>
      <p className="muted">Excel-dən yapışdırmaq üçün sütunları eyni sıra ilə seçin.</p>
      <Space wrap>
        <Button disabled={disabled || fields.length>=50} icon={<PlusOutlined/>} onClick={()=>add({})}>Ölçmə əlavə et</Button>
        {previous&&<Button disabled={disabled} onClick={()=>{form.setFieldValue(name,previous);setPrevious(null);}}>Yapışdırmanı geri qaytar</Button>}
      </Space>
    </>}</Form.List>
  </div>;
}
function clean(values) {
  const keep = value => value !== null && value !== undefined && value !== '';
  const compact = row => Object.fromEntries(Object.entries(row ?? {}).filter(([,v])=>keep(v)));
  const result = compact(values);
  for (const key of ['sample_id','equipment_id','tested_at','method','reason']) delete result[key];
  for (const key of ['ll','pl']) if (result[key]) result[key]=result[key].map(compact);
  for (const key of ['shrinkage','natural_masses','metadata']) {
    if (!Object.values(result[key] ?? {}).some(keep)) delete result[key];
    else result[key]=compact(result[key]);
  }
  return result;
}
export default function TestEditor({item,Lookup,readOnly,onSaved,onCancel}) {
  const [form]=Form.useForm();
  const method=Form.useWatch('method',form);
  const [result,setResult]=useState(item?.result);
  const [error,setError]=useState('');
  const [busy,setBusy]=useState(false);
  const key=useRef(null);
  async function run(mode) {
    setError(''); setBusy(true);
    try {
      if (mode!=='preview') await form.validateFields();
      const values=form.getFieldsValue(true);
      const measurements=clean(values);
      if (mode==='preview') {setResult(await api('/calculate',{method:'POST',body:{method:values.method,...measurements}})); return;}
      const body={sample_id:values.sample_id,equipment_id:values.equipment_id??null,tested_at:values.tested_at,method:values.method,measurements,mode};
      if (item) Object.assign(body,{version:item.version,reason:values.reason});
      else {
        const signature=JSON.stringify(body);
        if (key.current?.signature!==signature) key.current={signature,id:crypto.randomUUID()};
        body.request_key=key.current.id;
      }
      const saved=await api(item?'/tests/'+item.id:'/tests',{method:item?'PUT':'POST',body});
      onSaved(saved);
    } catch(e){setError(e.message||'Məcburi sahələri doldurun.');}
    finally {setBusy(false);}
  }
  return <div className="editorGrid">
    <Card title={item?'Sınaq · R'+item.revision:'Yeni laboratoriya sınağı'} extra={<Button onClick={onCancel}>Bağla</Button>}>
      <Form layout="vertical" form={form} disabled={readOnly||busy} initialValues={{method:'casagrande',tested_at:today(),pl_status:'measured',ll:[],pl:[],...item?.measurements,...(item?{method:item.method,tested_at:item.tested_at,sample_id:item.sample_id,equipment_id:item.equipment_id}:{})}}>
        {error && <Alert showIcon type="error" message={error} className="error" style={{marginBottom:16}}/>}
        <div className="row">
          <Form.Item name="sample_id" label="Nümunə" rules={[{required:true,message:'Nümunə seçin.'}]} style={{flex:'1 1 160px'}}>
            <Lookup collection="samples" initialLabel={item?.sample_code}/>
          </Form.Item>
          <Form.Item name="tested_at" label="Sınaq tarixi" rules={[{required:true,message:'Tarix seçin.'}]}><Input type="date"/></Form.Item>
        </div>
        <Form.Item name="method" label="LL metodu" rules={[{required:true}]}><Select options={Object.entries(methods).map(([value,label])=>({value,label}))}/></Form.Item>
        <Form.Item name="equipment_id" label="Avadanlıq"><Lookup collection="equipment" allowClear/></Form.Item>
        <Collapse defaultActiveKey={['ll','pl']} items={[
          {key:'ll',label:'Axıcılıq həddi · LL',children:<Rows name="ll" ll method={method} form={form} disabled={readOnly||busy} onError={setError}/>},
          {key:'pl',label:'Plastiklik həddi · PL',children:<><Form.Item name="pl_status" label="PL ölçmə statusu"><Select options={[['measured','Ölçülüb'],['np','NP · plastik deyil'],['not_tested','Aparılmayıb'],['invalid','Etibarsız']].map(([value,label])=>({value,label}))}/></Form.Item><Rows name="pl" form={form} disabled={readOnly||busy} onError={setError}/></>},
          {key:'sl',label:'Büzülmə həddi · SL',children:<div className="row">{[['mw','Nəm kütlə (g)'],['md','Quru kütlə (g)'],['vw','İlkin həcm (cm³)'],['vd','Quru həcm (cm³)'],['rho','Su sıxlığı (g/cm³)']].map(([key,label])=><MassInput key={key} path={['shrinkage',key]} label={label}/>)}</div>},
          {key:'soil',label:'Təbii nəmlik və ələk keçidləri',children:<><div className="row">{[['natural','Təbii nəmlik (%)'],['clay','Gil fraksiyası (%)'],['sieve10','№10 (%)'],['sieve40','№40 (%)'],['sieve200','№200 (%)']].map(([path,label])=><MassInput key={path} path={path} label={label}/>)}</div><p className="muted">Təbii nəmlik birbaşa daxil edilə və ya aşağıdakı kütlələrdən hesablana bilər.</p><div className="row">{[['m0','Boş M₀ (g)'],['m1','Nəm M₁ (g)'],['m2','Quru M₂ (g)']].map(([key,label])=><MassInput key={key} path={['natural_masses',key]} label={label}/>)}</div></>},
          {key:'metadata',label:'Nümunənin hazırlanması və müşahidə',children:<>
            <div className="row">
              <Form.Item name={['metadata','preparation']} label="Hazırlıq" style={{minWidth:140}}><Select allowClear options={[{value:'wet',label:'Yaş'},{value:'dry',label:'Quru'}]}/></Form.Item>
              <MassInput path={['metadata','sieve_size']} label="Ələk ölçüsü (mm)"/>
            </div>
            <Form.Item name={['metadata','observation']} label="Müşahidə"><Input.TextArea maxLength={4000} rows={3}/></Form.Item>
          </>},
        ]}/>
        {!readOnly && <>
          {item&&<Form.Item name="reason" label="Dəyişiklik səbəbi" rules={[{required:true,message:'Səbəbi yazın.'}]} style={{marginTop:14}}><Input maxLength={500}/></Form.Item>}
          <Space wrap style={{marginTop:16}}>
            {!item&&<Button onClick={()=>{form.setFieldsValue(demo);setResult(null);setError('');}}>Etalon ölçmələr</Button>}
            <Button onClick={()=>run('preview')}>Önizləmə</Button>
            <Button onClick={()=>run('draft')}>Qaralamanı saxla</Button>
            <Button type="primary" icon={<ExperimentOutlined/>} loading={busy} onClick={()=>run('calculate')}>Hesabla və saxla</Button>
          </Space>
        </>}
      </Form>
    </Card>
    <div className="stack">
      <Card title="Hesablama nəticələri">
        <div className="metrics">{['LL','PL','PI','SL','LI','CI','FI','TI','A'].map(k=><div className="metric" key={k}>{k}<b>{number(result?.[k])}{['LL','PL','PI','SL'].includes(k)&&result?.[k]!=null?' %':''}</b></div>)}</div>
        {result?.zone&&<p>USCS ilkin zona <strong>{result.zone}</strong></p>}
        {result?.aashto&&<p>AASHTO ilkin qrup <strong>{result.aashto.group} · GI {result.aashto.gi}</strong></p>}
        {result?.warnings?.map(w=><Alert key={w} showIcon type="warning" message={w} style={{marginTop:10}}/>)}
      </Card>
      <Card title="Axıcılıq qrafiki"><Chart result={result} method={method||'casagrande'}/></Card>
    </div>
  </div>;
}
