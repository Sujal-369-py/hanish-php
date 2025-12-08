from fastapi import FastAPI, HTTPException
from pydantic import BaseModel, field_validator
from fastapi.middleware.cors import CORSMiddleware
from fastapi.responses import FileResponse, HTMLResponse
from fastapi.staticfiles import StaticFiles
from dotenv import load_dotenv
import os
import resend
import base64
from langchain_groq import ChatGroq

load_dotenv()

RESEND_KEY = os.getenv("RESEND_API_KEY")
GROQ_KEY = os.getenv("GROQ_API_KEY")

if not RESEND_KEY or not GROQ_KEY:
    print("❌ ERROR: Missing values in .env")

app = FastAPI()

# CORS
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Mount current folder for css + js
app.mount("/static", StaticFiles(directory=".", html=False), name="static")

# Serve index.html on "/"
@app.get("/", response_class=HTMLResponse)
def serve_home():
    return FileResponse("index.html")

# LLM
llm = ChatGroq(
    model="llama-3.1-8b-instant",
    temperature=0.2
)

class EmailRequest(BaseModel):
    receiver: str 
    subject: str
    description: str
    attach_resume: bool = False

    @field_validator("receiver")
    def check_email(value):
        if "@" not in value:
            raise ValueError("Email is invalid.") 
        return value

def generate_email(subject, description):
    prompt = f"""
    Write a clear, professional email.

    Subject: {subject}
    Description: {description}

    The email MUST end EXACTLY like this:
    Regards,
    Sujal

    Format strictly like this:

    SUBJECT: <subject>
    BODY:
    <message>
    Regards,
    Sujal
    """
    response = llm.invoke(prompt)
    return response.content

def parse_email(text):
    try:
        subject_part, body_part = text.split("BODY:")
        subject = subject_part.replace("SUBJECT:", "").strip()
        body = body_part.strip()
        return subject, body
    except:
        return "Generated Email", text

# ---- Resend Email Sender ----
def send_email_resend(receiver, subject, body, attach_resume_flag):
    resend.api_key = RESEND_KEY

    attachments = []

    if attach_resume_flag:
        path = "resume.pdf"
        if not os.path.exists(path):
            raise HTTPException(status_code=500, detail="Resume missing")
        with open(path, "rb") as f:
            file_data = f.read()

        attachments.append({
            "filename": "Sujal_Resume.pdf",
            "content": base64.b64encode(file_data).decode("utf-8"),
        })

    try:
        resend.Emails.send({
            "from": "Sujal <onboarding@resend.dev>",
            "to": [receiver],
            "subject": subject,
            "html": body.replace("\n", "<br>"),
            "attachments": attachments
        })

    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))

@app.post("/send-email")
def send_ai_email(data: EmailRequest):
    text = generate_email(data.subject, data.description)
    subject, body = parse_email(text)

    send_email_resend(
        data.receiver,
        subject,
        body,
        data.attach_resume
    )

    return {
        "status": "sent",
        "final_subject": subject,
        "final_body": body,
        "resume_attached": data.attach_resume
    }
