# DOCX to PDF Converter

A lightweight PHP service for converting DOCX documents to PDF using LibreOffice in a Docker container.

## Running

Build and start container:

```bash
docker compose up --build
```

The service will be available at:

```
http://localhost:8080
```

## Usage

send a POST request with a DOCX file:

```bash
curl -X POST \
    -F "file=@document.docx" \
    http://localhost:8080 \
    --output result.pdf
```

## How it works

1. Upload a DOCX file.
2. Save it to a temporary directory.
3. Convert it to a PDF using LibreOffice in headless mode.
4. Return the generated PDF.
5. Remove all temporary files.