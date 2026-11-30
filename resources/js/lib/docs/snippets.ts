import type { CodeTab } from '@/components/design/CodeSnippetBlock.svelte';
import type { DocEndpointSpec } from '@/types/docs';

export function normalizeBaseUrl(appUrl?: string): string {
    if (typeof appUrl !== 'string' || appUrl.trim().length === 0) {
        return 'http://localhost:8000';
    }

    return appUrl.trim().replace(/\/+$/, '');
}

export function buildEndpointCodeTabs(
    kind: DocEndpointSpec['snippetKind'],
    baseUrl: string,
): CodeTab[] {
    const cleanUrl = normalizeBaseUrl(baseUrl);

    switch (kind) {
        case 'device':
            return buildDeviceSnippets(cleanUrl);
        case 'text':
            return buildTextMessageSnippets(cleanUrl);
        case 'media-url':
            return buildMediaUrlSnippets(cleanUrl);
        case 'media-file':
            return buildMediaUploadSnippets(cleanUrl);
    }
}

export function buildWebhookVerificationSnippet(): CodeTab[] {
    return [
        {
            id: 'node',
            label: 'JavaScript',
            code: `import crypto from 'node:crypto';

export function verifyWhatsPrimeSignature(rawBody, signatureHeader, secret) {
  if (!signatureHeader || !secret) return false;

  const expected = crypto
    .createHmac('sha256', secret)
    .update(rawBody, 'utf8')
    .digest('hex');

  const a = Buffer.from(expected, 'utf8');
  const b = Buffer.from(signatureHeader.toLowerCase(), 'utf8');

  return a.length === b.length && crypto.timingSafeEqual(a, b);
}`,
        },
        {
            id: 'php',
            label: 'PHP',
            code: `$rawBody = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_WHATSPRIME_SIGNATURE'] ?? '';
$expected = hash_hmac('sha256', $rawBody, $webhookSecret);

if (! hash_equals($expected, strtolower($signature))) {
    http_response_code(401);
    exit('Invalid signature');
}`,
        },
        {
            id: 'python',
            label: 'Python',
            code: `import hmac
import hashlib

def verify_signature(raw_body: bytes, signature_header: str, secret: str) -> bool:
    expected = hmac.new(secret.encode(), raw_body, hashlib.sha256).hexdigest()
    return hmac.compare_digest(expected, signature_header.lower())`,
        },
    ];
}

function buildDeviceSnippets(baseUrl: string): CodeTab[] {
    const url = `${baseUrl}/api/v1/device`;

    return [
        {
            id: 'curl',
            label: 'cURL',
            code: `curl -X GET "${url}" \\
  -H "Accept: application/json" \\
  -H "X-Api-Key: wp_key_your_secret_token"`,
        },
        {
            id: 'js',
            label: 'JavaScript',
            code: `const response = await fetch('${url}', {
  method: 'GET',
  headers: {
    Accept: 'application/json',
    'X-Api-Key': process.env.WHATSPRIME_API_KEY,
  },
});

const status = await response.json();`,
        },
        {
            id: 'php',
            label: 'PHP (Laravel)',
            code: `$response = Http::withHeaders([
    'Accept' => 'application/json',
    'X-Api-Key' => config('services.whatsprime.key'),
])->get('${url}');

$gateway = $response->json('gateway');
$quota = $response->json('quota');`,
        },
        {
            id: 'python',
            label: 'Python',
            code: `import os
import requests

response = requests.get(
    "${url}",
    headers={
        "Accept": "application/json",
        "X-Api-Key": os.environ["WHATSPRIME_API_KEY"],
    },
    timeout=15,
)
data = response.json()`,
        },
    ];
}

function buildTextMessageSnippets(baseUrl: string): CodeTab[] {
    const url = `${baseUrl}/api/v1/messages/text`;

    return [
        {
            id: 'curl',
            label: 'cURL',
            code: `curl -X POST "${url}" \\
  -H "Accept: application/json" \\
  -H "Content-Type: application/json" \\
  -H "X-Api-Key: wp_key_your_secret_token" \\
  -d '{
    "to": "6281234567890",
    "text": "Order #4092 confirmed and dispatched."
  }'`,
        },
        {
            id: 'js',
            label: 'JavaScript',
            code: `const response = await fetch('${url}', {
  method: 'POST',
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
    'X-Api-Key': process.env.WHATSPRIME_API_KEY,
  },
  body: JSON.stringify({
    to: '6281234567890',
    text: 'Order #4092 confirmed and dispatched.',
  }),
});

if (!response.ok) {
  const err = await response.json();
  throw new Error(err.message);
}

const receipt = await response.json();`,
        },
        {
            id: 'php',
            label: 'PHP (Laravel)',
            code: `$response = Http::withHeaders([
    'Accept' => 'application/json',
    'X-Api-Key' => config('services.whatsprime.key'),
])->post('${url}', [
    'to' => '6281234567890',
    'text' => 'Order #4092 confirmed and dispatched.',
]);

$messageId = $response->json('data.id');`,
        },
        {
            id: 'python',
            label: 'Python',
            code: `import os
import requests

response = requests.post(
    "${url}",
    headers={
        "Accept": "application/json",
        "X-Api-Key": os.environ["WHATSPRIME_API_KEY"],
    },
    json={
        "to": "6281234567890",
        "text": "Order #4092 confirmed and dispatched.",
    },
    timeout=15,
)
response.raise_for_status()
receipt = response.json()`,
        },
    ];
}

function buildMediaUrlSnippets(baseUrl: string): CodeTab[] {
    const url = `${baseUrl}/api/v1/messages/media`;

    return [
        {
            id: 'curl',
            label: 'cURL',
            code: `curl -X POST "${url}" \\
  -H "Accept: application/json" \\
  -H "Content-Type: application/json" \\
  -H "X-Api-Key: wp_key_your_secret_token" \\
  -d '{
    "to": "6281234567890",
    "type": "document",
    "media_url": "https://cdn.example.com/invoices/4092.pdf",
    "filename": "invoice-4092.pdf",
    "caption": "Your monthly invoice is attached."
  }'`,
        },
        {
            id: 'js',
            label: 'JavaScript',
            code: `const response = await fetch('${url}', {
  method: 'POST',
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
    'X-Api-Key': process.env.WHATSPRIME_API_KEY,
  },
  body: JSON.stringify({
    to: '6281234567890',
    type: 'image',
    media_url: 'https://cdn.example.com/receipts/4092.png',
    caption: 'Receipt for order #4092',
  }),
});`,
        },
        {
            id: 'php',
            label: 'PHP (Laravel)',
            code: `$response = Http::withHeaders([
    'Accept' => 'application/json',
    'X-Api-Key' => config('services.whatsprime.key'),
])->post('${url}', [
    'to' => '6281234567890',
    'type' => 'document',
    'media_url' => 'https://cdn.example.com/invoices/4092.pdf',
    'filename' => 'invoice-4092.pdf',
    'caption' => 'Your monthly invoice is attached.',
]);`,
        },
        {
            id: 'python',
            label: 'Python',
            code: `import os
import requests

response = requests.post(
    "${url}",
    headers={
        "Accept": "application/json",
        "X-Api-Key": os.environ["WHATSPRIME_API_KEY"],
    },
    json={
        "to": "6281234567890",
        "type": "image",
        "media_url": "https://cdn.example.com/receipts/4092.png",
        "caption": "Receipt for order #4092",
    },
    timeout=20,
)`,
        },
    ];
}

function buildMediaUploadSnippets(baseUrl: string): CodeTab[] {
    const url = `${baseUrl}/api/v1/messages/media`;

    return [
        {
            id: 'curl',
            label: 'cURL (Multipart)',
            code: `curl -X POST "${url}" \\
  -H "Accept: application/json" \\
  -H "X-Api-Key: wp_key_your_secret_token" \\
  -F "to=6281234567890" \\
  -F "type=document" \\
  -F "file=@./invoice-4092.pdf" \\
  -F "caption=Invoice #4092"`,
        },
        {
            id: 'js',
            label: 'JavaScript (FormData)',
            code: `const form = new FormData();
form.append('to', '6281234567890');
form.append('type', 'document');
form.append('file', pdfBlob, 'invoice-4092.pdf');
form.append('caption', 'Invoice #4092');

const response = await fetch('${url}', {
  method: 'POST',
  headers: {
    Accept: 'application/json',
    'X-Api-Key': process.env.WHATSPRIME_API_KEY,
  },
  body: form,
});`,
        },
        {
            id: 'php',
            label: 'PHP (Multipart)',
            code: `$response = Http::withHeaders([
    'Accept' => 'application/json',
    'X-Api-Key' => config('services.whatsprime.key'),
])
    ->attach('file', file_get_contents($path), 'invoice-4092.pdf')
    ->post('${url}', [
        'to' => '6281234567890',
        'type' => 'document',
        'caption' => 'Invoice #4092',
    ]);`,
        },
    ];
}
