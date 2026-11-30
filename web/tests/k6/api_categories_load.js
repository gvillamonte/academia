import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  stages: [
    { duration: '5s', target: 5 },
    { duration: '10s', target: 15 },
    { duration: '5s', target: 0 },
  ],
  thresholds: {
    http_req_duration: ['p(95)<800'],
    checks: ['rate>0.95'],
    http_req_failed: ['rate<0.01'],
  },
};

export default function () {
  const params = {
    headers: {
      Authorization: 'sfgfgdfhdfhdgfhrtwertwedsfasdfasde',
    },
  };

  const res = http.get('http://api.academy.com/categories', params);

  check(res, {
    'status es 200': (r) => r.status === 200,
    'JSON contiene status 200': (r) => r.body.includes('"status": 200') || r.body.includes('"status":200'),
    'devuelve categorias': (r) => r.body.includes('Programacion'),
  });

  sleep(0.5);
}
