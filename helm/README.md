# Brogram Helm Chart

WordPress deployment using Bitnami WordPress chart with the Liftz theme, Istio VirtualService, and MariaDB.

## Prerequisites

- Kubernetes cluster with Istio (Gateway at `istio-system/danny-gateway`)
- Helm 3.8+
- `helm dependency update` run (or `helm install` will fetch deps automatically)

## Install

```bash
helm dependency update
helm install brogram . -n brogram --create-namespace -f values.yaml
```

With Argo CD: point the Application to this chart and use `values.yaml`.

## Configuration

| Key | Description |
|-----|-------------|
| `wordpress.wordpressUsername` | WordPress admin user |
| `wordpress.wordpressPassword` | WordPress admin password |
| `wordpress.mariadb.auth.*` | MariaDB credentials |
| `istio.virtualService.host` | Domain (e.g. brogram.dannysickels.com) |
| `istio.virtualService.gateway` | Istio Gateway (namespace/name) |

## Production

Use Kubernetes Secrets instead of plaintext passwords:

```yaml
wordpress:
  existingSecret: brogram-wordpress-secret  # key: wordpress-password
  mariadb:
    auth:
      existingSecret: brogram-mariadb-secret  # keys: mariadb-root-password, mariadb-password
```

## No deployment.yaml

The Bitnami WordPress subchart provides Deployment, Service, PVC, Secrets, etc. This chart adds the Istio VirtualService only.
