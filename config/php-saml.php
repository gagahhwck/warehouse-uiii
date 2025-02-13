<?php

return [
  'strict' => true,

  // Enable debug mode (to print errors)
  'debug' => true,

  // Service Provider settings
  'sp' => [
    'entityId' => env('APP_URL').'/saml/metadata',
    'assertionConsumerService' => [
      'url' => env('APP_URL').'/saml/acs',
      'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
    ],
    'NameIDFormat' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress',
    // 'x509cert' => '<cert.pem contents here>',
    // 'privateKey' => '<key.pem contents here>',
  ],

  // IdP settings
  'idp' => [
    'entityId' => env('SSO_URL').'/saml/metadata',
    'singleSignOnService' => [
      'url' => env('SSO_URL').'/login',
      'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
    ],
    'singleLogoutService' => [
      'url' => env('SSO_URL').'/saml/logout',
      'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
    ],
    'x509cert' => 'MIIEiTCCA3GgAwIBAgIUcK3PQTpSFjsRXe1Pi7ZWgUIFw2IwDQYJKoZIhvcNAQEL
BQAwgdMxCzAJBgNVBAYTAklEMRMwEQYDVQQIDApKYXdhIEJhcmF0MQ4wDAYDVQQH
DAVEZXBvazEyMDAGA1UECgwpVW5pdmVyc2l0YXMgSXNsYW0gSW50ZXJuYXNpb25h
bCBJbmRvbmVzaWExIjAgBgNVBAsMGVB1c2F0IFRla25vbG9naSBJbmZvcm1hc2kx
HjAcBgNVBAMMFU1hdWxhbmEgS2V2aW4gUHJhZGFuYTEnMCUGCSqGSIb3DQEJARYY
bWF1bGFuYS5rZXZpbkB1aWlpLmFjLmlkMB4XDTI1MDEzMTAxMzA1NVoXDTQ1MDEy
NjAxMzA1NVowgdMxCzAJBgNVBAYTAklEMRMwEQYDVQQIDApKYXdhIEJhcmF0MQ4w
DAYDVQQHDAVEZXBvazEyMDAGA1UECgwpVW5pdmVyc2l0YXMgSXNsYW0gSW50ZXJu
YXNpb25hbCBJbmRvbmVzaWExIjAgBgNVBAsMGVB1c2F0IFRla25vbG9naSBJbmZv
cm1hc2kxHjAcBgNVBAMMFU1hdWxhbmEgS2V2aW4gUHJhZGFuYTEnMCUGCSqGSIb3
DQEJARYYbWF1bGFuYS5rZXZpbkB1aWlpLmFjLmlkMIIBIjANBgkqhkiG9w0BAQEF
AAOCAQ8AMIIBCgKCAQEAs1Z00g0SLtlbJveyraPX78EKgo/Puf7ZETE5jHX4nCkV
wHDa5jPf5Usfsrz8ZfiKPGMalq0AUbTWIGq9tRxHYWYeM11544arTcYvK3tqhhD/
JX1ZNk8F9F3gVq0SCMxWtzM68dGN4s3yDwwwWf6BhQWHVfrRYu3SBv74Vv/aFoRJ
cgAvtR8MUlBwcllZ2JRuJnwY5PdX708EokDa/5zkC8NyJr+afGSJJQXJIbP62wRi
g/TNT6PqR0etBob7ODJLcwfG0UX5sonHsC0ZWfSseVQX3U5sOBf+L9kTcEZlpNAd
yJ0uW9RvTdHdLRc0naQL69Q7xIqWy4ESnDge3etj8wIDAQABo1MwUTAdBgNVHQ4E
FgQUD+OggbgMcOLi2oVuUPM4BoUAUcEwHwYDVR0jBBgwFoAUD+OggbgMcOLi2oVu
UPM4BoUAUcEwDwYDVR0TAQH/BAUwAwEB/zANBgkqhkiG9w0BAQsFAAOCAQEAUnFc
PWGG6bNLKGZWNAuVA9MhfAyBeEMq7u25WWxzCXVTaCin3+L8RISJcvfJiMRgviH+
oc85MwiBOK//MDVDXmtmqQniFmlvsZpMTaxzXGqrIrmtn7ueoXQsCA9tyviJ8K51
FXtBf+aFL8WcJK6eq2dBZiCEhmC1M4SlIoN+MrC4HfZrGF6tnlKvualzpYdH7WFu
HD1lK9yBU5RPqDt7zK19DgXUikR9HLL1YvV0tHQTb1cwH8lKCI7khdiPLEhq1jKy
M90Sw4qmMtHg0nVbMRFLgUy2Y8dduhZfgIJoOhaxDhePsyhGezfenTBimv6Vvwbh
45QEj3GpJ4P7TdLixw==',
  ],

  'security' => [
    'authnRequestsSigned' => false,
    'allowRepeatAttributeName' => false,
  ],
];
