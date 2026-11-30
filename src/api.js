let csrf;
export async function api(path, options = {}) {
  const { method = 'GET', body } = options;
  const response = await fetch('/api' + path, {
    method, credentials: 'same-origin',
    headers: { Accept: 'application/json', ...(body !== undefined ? { 'Content-Type': 'application/json' } : {}), ...(csrf && method !== 'GET' ? { 'X-CSRF-TOKEN': csrf } : {}) },
    body: body === undefined ? undefined : JSON.stringify(body),
  });
  if (!response.headers.get('content-type')?.includes('application/json')) throw new Error('Laboratoriya serverinə qoşulmaq mümkün olmadı.');
  const data = await response.json();
  if (!response.ok) throw new Error(Object.values(data.errors ?? {}).flat().join(' ') || data.message || 'Sorğu tamamlanmadı.');
  if (data.csrf) csrf = data.csrf;
  return data;
}
export function today() {
  return new Intl.DateTimeFormat('sv-SE', {timeZone:'Asia/Baku'}).format(new Date());
}
export const number = value => value == null ? '—' : new Intl.NumberFormat('az-AZ',{maximumFractionDigits:2}).format(value);
export const methods = {casagrande:'Casagrande · çoxnöqtəli','casagrande-one':'Casagrande · birnöqtəli',cone80:'Fall Cone · 80 g / 30°',cone60:'Fall Cone · 60 g / 60°'};
export const statuses = {draft:'Qaralama',calculated:'Hesablanıb',reviewed:'Yoxlanıb',approved:'Daxili təsdiq'};
export const colors = {draft:'default',calculated:'processing',reviewed:'cyan',approved:'success'};
