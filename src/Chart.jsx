import React from 'react';
import { CartesianGrid, ComposedChart, Line, Scatter, ReferenceLine, ResponsiveContainer, Tooltip, XAxis, YAxis } from 'recharts';
import { Empty } from 'antd';
import { number } from './api';

export default function Chart({ result, method }) {
  if (!result?.points?.length) return <Empty image={Empty.PRESENTED_IMAGE_SIMPLE} description="LL ölçmələri hesablandıqda qrafik burada görünəcək." />;
  const transform = x => result.logarithmic ? Math.log10(x) : x;
  const data = result.points.map(p => ({ x: transform(p.x), actual: p.water, source: p.x }));
  if (result.reference != null) {
    const extent = data.map(p => p.x).concat(transform(result.reference));
    [Math.min(...extent), Math.max(...extent)].forEach(x => data.push({x, fit:result.slope*x+result.intercept}));
  }
  data.sort((a,b) => a.x-b.x);
  return <>
    <div role="img" aria-label="Ölçülmüş nəmlik, reqressiya xətti və LL istinad nöqtəsi">
      <ResponsiveContainer width="100%" height={245}>
        <ComposedChart data={data} margin={{top:10,right:15,bottom:18,left:0}}>
          <CartesianGrid stroke="#deeaef" strokeDasharray="3 4"/>
          <XAxis type="number" dataKey="x" domain={['dataMin','dataMax']} tickFormatter={x=>number(result.logarithmic?10**x:x)} label={{value:method.startsWith('cone')?'Batma (mm)':'Zərbə sayı',position:'insideBottom',offset:-12}}/>
          <YAxis domain={['auto','auto']} width={38} tickFormatter={number}/>
          <Tooltip formatter={(v,k)=>[number(v)+' %',k==='fit'?'Reqressiya':'Nəmlik']} labelFormatter={x=>number(result.logarithmic?10**x:x)} />
          {result.reference != null && <ReferenceLine x={transform(result.reference)} stroke="#ca8a31" strokeDasharray="4 4"/>}
          <Line dataKey="fit" stroke="#087d73" dot={false} connectNulls isAnimationActive={false}/>
          <Scatter dataKey="actual" data={data.filter(p=>p.actual!=null)} fill="#087d73" isAnimationActive={false}/>
        </ComposedChart>
      </ResponsiveContainer>
    </div>
    {result.slope != null && <p className="muted">w = {number(result.slope)} × {result.logarithmic?'log₁₀(x)':'x'} {result.intercept < 0 ? '−' : '+'} {number(Math.abs(result.intercept))} · R² {number(result.r2)}</p>}
  </>;
}
