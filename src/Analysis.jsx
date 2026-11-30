import React,{useState} from 'react';
import {Alert,Card,Empty,Input,Select,Space,Table} from 'antd';
import {CartesianGrid,ReferenceLine,ResponsiveContainer,Scatter,ScatterChart,Tooltip,XAxis,YAxis} from 'recharts';
import {methods,number} from './api';

const limits=[['LL','#087e72'],['PL','#aa5b16'],['PI','#415eaa']];
function statistics(values) {
  const sorted=[...values].sort((a,b)=>a-b);
  const n=sorted.length;
  if (!n) return {n};
  const mean=sorted.reduce((a,b)=>a+b,0)/n;
  const median=(sorted[Math.floor((n-1)/2)]+sorted[Math.floor(n/2)])/2;
  const sd=n>1?Math.sqrt(sorted.reduce((sum,x)=>sum+(x-mean)**2,0)/(n-1)):null;
  return {n,min:sorted[0],max:sorted[n-1],mean,median,sd,cv:sd!=null&&mean!==0?100*sd/mean:null};
}
export default function Analysis({useLoad,Lookup}) {
  const [borehole,setBorehole]=useState(null);
  const [method,setMethod]=useState('');
  const [from,setFrom]=useState('');
  const [to,setTo]=useState('');
  const filter=new URLSearchParams({borehole_id:borehole??'',method,from,to});
  const {data,error,loading}=useLoad('/analysis?'+filter);
  const rows=data?.rows??[];
  const profile=rows.map(row=>({...row,depth:(Number(row.depth_from)+Number(row.depth_to))/2}));
  const plastic=rows.filter(row=>row.LL!=null&&row.PI!=null);
  const maxLL=Math.max(60,...plastic.map(row=>row.LL));
  const maxPI=Math.max(40,...plastic.map(row=>row.PI),.73*(maxLL-20));
  return <>
    <Card><Space wrap>
      <div style={{width:205}}><label htmlFor="analysis-hole">Quyu</label><Lookup id="analysis-hole" collection="boreholes" value={borehole} onChange={setBorehole} allowClear /></div>
      <div><label htmlFor="analysis-method">Metod</label><br/><Select id="analysis-method" allowClear style={{width:210}} options={Object.entries(methods).map(([value,label])=>({value,label}))} value={method||undefined} onChange={v=>setMethod(v??'')}/></div>
      <div><label htmlFor="analysis-from">Başlanğıc tarixi</label><Input id="analysis-from" type="date" value={from} onChange={e=>setFrom(e.target.value)}/></div>
      <div><label htmlFor="analysis-to">Son tarix</label><Input id="analysis-to" type="date" value={to} onChange={e=>setTo(e.target.value)}/></div>
    </Space></Card>
    {error&&<Alert type="error" showIcon message={error}/>}
    {data?.truncated&&<Alert type="info" showIcon message="Ən son 500 nəticə göstərilir. Daha dar tarix və ya quyu filtri seçin."/>}
    <div className="editorGrid">
      <Card title="Dərinlik profili" loading={loading}>
        {!profile.length?<Empty description="Hesablanmış nəticə yoxdur"/>:<>
          <ResponsiveContainer width="100%" height={300}>
            <ScatterChart margin={{top:10,right:15,bottom:18,left:22}}>
              <CartesianGrid strokeDasharray="3 4" />
              <XAxis type="number" dataKey="value" unit="%" label={{value:'Hədd (%)',position:'insideBottom',offset:-10}}/>
              <YAxis type="number" dataKey="depth" reversed domain={['dataMin','dataMax']} unit=" m" label={{value:'Dərinlik',angle:-90,position:'insideLeft',offset:-9}}/>
              <Tooltip formatter={number}/>
              {limits.map(([key,fill])=><Scatter key={key} name={key} fill={fill} data={profile.filter(row=>row[key]!=null).map(row=>({...row,value:row[key]}))}/>)}
            </ScatterChart>
          </ResponsiveContainer>
          <div className="row">{limits.map(([key,color])=><strong key={key} style={{color}}>{key}</strong>)}</div>
        </>}
      </Card>
      <Card title="İlkin plastiklik diaqramı" loading={loading}>
        {!plastic.length?<Empty description="LL və PI olan nəticə yoxdur"/>:<ResponsiveContainer width="100%" height={300}>
          <ScatterChart margin={{top:10,right:18,bottom:18,left:12}}>
            <CartesianGrid strokeDasharray="3 4"/>
            <XAxis type="number" dataKey="LL" domain={[0,maxLL]} label={{value:'LL (%)',position:'insideBottom',offset:-10}}/>
            <YAxis type="number" dataKey="PI" domain={[0,maxPI]} label={{value:'PI (%)',angle:-90,position:'insideLeft'}}/>
            <ReferenceLine x={50} stroke="#627685" strokeDasharray="4 4"/>
            <ReferenceLine segment={[{x:20,y:0},{x:maxLL,y:.73*(maxLL-20)}]} stroke="#627685" label="A xətti"/>
            <Scatter data={plastic} fill="#087e72"/>
            <Tooltip formatter={number}/>
          </ScatterChart>
        </ResponsiveContainer>}
      </Card>
    </div>
    <Card title="Göstərilən nəticələrin statistikası">
      <Table rowKey="indicator" pagination={false} dataSource={limits.map(([indicator])=>({indicator,...statistics(rows.map(row=>row[indicator]).filter(x=>x!=null))}))}
        columns={[{title:'Göstərici',dataIndex:'indicator'},...Object.entries({n:'n',min:'Minimum',max:'Maksimum',mean:'Orta',median:'Median',sd:'Standart kənarlaşma',cv:'Variasiya (%)'}).map(([dataIndex,title])=>({dataIndex,title,render:number}))]}/>
    </Card>
  </>;
}
