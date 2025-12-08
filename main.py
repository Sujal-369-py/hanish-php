from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from fastapi.middleware.cors import CORSMiddleware
from dotenv import load_dotenv
import os
import smtplib
from email.mime.text import MIMEText
from email.mime.multipart import MIMEMultipart
from email.mime.application import MIMEApplication
from langchain_groq import ChatGroq

# Load environment variables
load_dotenv()

EMAIL = os.getenv("EMAIL_ADDRESS")
PASSWORD = os.getenv("EMAIL_PASSWORD")
GROQ_KEY = os.getenv("GROQ_API_KEY")

if not EMAIL or not PASSWORD or not GROQ_KEY:
    print("❌ ERROR: Missing values in .env file")

app = FastAPI()

# Enable CORS
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# LLM Setup
llm = ChatGroq(
    model="llama-3.1-8b-instant",
    temperature=0.2
)

# Request Model
class EmailRequest(BaseModel):
    receiver: str
    subject: str
    description: str
    attach_resume: bool = False   


# ---- AI Email Generation ----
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


# ---- Parse AI Output ----
def parse_email(text):
    try:
        subject_part, body_part = text.split("BODY:")
        subject = subject_part.replace("SUBJECT:", "").strip()
        body = body_part.strip()
        return subject, body
    except:
        return "Generated Email", text


# ---- Attach Resume ----
def attach_resume(msg):
    path = "resume.pdf"     # <--- your resume file path
    if not os.path.exists(path):
        raise HTTPException(status_code=500, detail="Resume file missing!")

    with open(path, "rb") as f:
        file_data = f.read()

    resume_attachment = MIMEApplication(file_data, _subtype="pdf")
    resume_attachment.add_header("Content-Disposition", "attachment", filename="Sujal_Resume.pdf")
    msg.attach(resume_attachment)


# ---- SMTP Sender ----
def send_email(receiver, subject, body, attach_resume_flag):
    try:
        msg = MIMEMultipart()
        msg["From"] = EMAIL
        msg["To"] = receiver
        msg["Subject"] = subject

        msg.attach(MIMEText(body, "plain"))

        if attach_resume_flag:
            attach_resume(msg)

        server = smtplib.SMTP("smtp.gmail.com", 587)
        server.starttls()
        server.login(EMAIL, PASSWORD)
        server.send_message(msg)
        server.quit()

    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))


# ---- API Endpoint ----
@app.post("/send-email")
def send_ai_email(data: EmailRequest):

    # Step 1: AI Draft
    text = generate_email(data.subject, data.description)

    # Step 2: Parse output
    subject, body = parse_email(text)

    # Step 3: Send email
    send_email(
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
