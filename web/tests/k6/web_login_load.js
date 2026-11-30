import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  vus: 5,
  duration: '10s',
  thresholds: {
    http_req_duration: ['p(95)<500'],
    checks: ['rate>0.95'],
    http_req_failed: ['rate<0.01'],
  },
};

export default function () {
  const res = http.get('http://web.academy.com/login');

  check(res, {
    'status es 200': (r) => r.status === 200,
    'contiene titulo Iniciar Sesion': (r) => r.body.includes('Iniciar Sesión'),
    'incluye campo csrf_token': (r) => r.body.includes('name="csrf_token"'),
  });

  sleep(0.5);
}
