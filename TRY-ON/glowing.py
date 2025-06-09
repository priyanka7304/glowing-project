import os
from flask import Flask, request, send_file, jsonify
from PIL import Image, ImageDraw, ImageFilter
import cv2
import dlib
from imutils import face_utils
import torch
import numpy as np
from model import BiSeNet
app = Flask(__name__)

IMG_FOLDER = 'static/img'
if not os.path.exists(IMG_FOLDER):
    os.makedirs(IMG_FOLDER)

# Load models
try:
    net=None
    faceDetector = dlib.get_frontal_face_detector()
    landmarkDetector = dlib.shape_predictor("D:\\TRY-ON\\shape_predictor_68_face_landmarks.dat")
except Exception as e:
    raise RuntimeError(f"Error loading dlib models: {str(e)}")

def load_model(MODEL_PATH):
    global net
    if net is None:
        net = BiSeNet(n_classes=19)
        state_dict = torch.load(MODEL_PATH, map_location=torch.device('cpu'), weights_only=True)
        net.load_state_dict(state_dict)
        net.eval()
    return net  # Fix: Return the model

def apply_hair_color(frame, color):
    try:
        #net = load_model("E:/tryon/dlib1/79999_iter.pth")
        net = load_model("D:/TRY-ON/79999_iter.pth")
        frame_resized = cv2.resize(frame, (512, 512))
        frame_rgb = cv2.cvtColor(frame_resized, cv2.COLOR_BGR2RGB)
        
        image_tensor = torch.tensor(frame_rgb.copy()).permute(2, 0, 1).unsqueeze(0).float() / 255.0
        
        with torch.no_grad():
            output = net(image_tensor)[0]
            parsing = output.argmax(1).squeeze().cpu().numpy()
        
        hair_mask = (parsing == 17).astype(np.uint8) * 255
        hair_region = cv2.bitwise_and(frame_resized, frame_resized, mask=hair_mask)
        
        hsv = cv2.cvtColor(hair_region, cv2.COLOR_BGR2HSV)
        h, s, v = cv2.split(hsv)
        
        new_hue = np.full_like(h, color[0] // 2)
        new_s = cv2.addWeighted(s, 0.5, np.full_like(s, 200), 0.5, 0)
        hsv_colored = cv2.merge([new_hue, new_s, v])
        
        colored_hair = cv2.cvtColor(hsv_colored, cv2.COLOR_HSV2BGR)
        alpha = 0.5
        blended_hair = cv2.addWeighted(frame_resized, 1 - alpha, colored_hair, alpha, 0)
        
        result = np.where(hair_mask[:, :, None] == 255, blended_hair, frame_resized)
        
        return result, True
    except Exception as e:
        raise RuntimeError(f"Error during hair color application: {str(e)}")

def apply_blush(frame, color):
    try:
        gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)
        faces = faceDetector(gray, 0)
        brightness=50
        if len(faces) == 0:
            return frame, False  # Return original frame if no faces are detected

        for face in faces:
            face_landmarks = landmarkDetector(gray, face)
            face_landmarks = face_utils.shape_to_np(face_landmarks)

            left_cheek = np.array([
                (face_landmarks[2][0] + 10, face_landmarks[2][1] - 10),
                (face_landmarks[4][0] - 10, face_landmarks[4][1] - 5),
                (face_landmarks[30][0] - 30, face_landmarks[30][1] - 15)
            ], np.int32)

            right_cheek = np.array([
                (face_landmarks[14][0] - 10, face_landmarks[14][1] - 10),
                (face_landmarks[12][0] + 10, face_landmarks[12][1] - 5),
                (face_landmarks[30][0] + 30, face_landmarks[30][1] - 15)
            ], np.int32)

            blush_mask = np.zeros_like(frame, dtype=np.uint8)
            cv2.fillPoly(blush_mask, [left_cheek], color)
            cv2.fillPoly(blush_mask, [right_cheek], color)

            blush_mask = cv2.GaussianBlur(blush_mask, (45, 45), 35)  # Increased blur for better blend
            frame = cv2.addWeighted(frame, 1, blush_mask, 0.35, 0)  # Increased blush visibility

        return frame, True
    except Exception as e:
         raise RuntimeError(f"Error during blush application: {str(e)}")
    
def apply_lip_color(frame,color):
    try:
        gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)
        faces = faceDetector(gray, 0)

        if len(faces) == 0:
            return frame, False  # Return original frame if no faces are detected

        for face in faces:
            face_landmarks = landmarkDetector(gray, face)
            face_landmarks = face_utils.shape_to_np(face_landmarks)

            mask = np.zeros_like(frame, dtype=np.uint8)
            outer_lip_points = face_landmarks[48:60]
            inner_lip_points = face_landmarks[60:68]

            outer_lip_hull = cv2.convexHull(outer_lip_points)
            cv2.fillConvexPoly(mask, outer_lip_hull, (255, 255, 255))
            inner_lip_hull = cv2.convexHull(inner_lip_points)
            cv2.fillConvexPoly(mask, inner_lip_hull, (0, 0, 0))

            mask_gray = cv2.cvtColor(mask, cv2.COLOR_BGR2GRAY)
            _, binary_mask = cv2.threshold(mask_gray, 1, 255, cv2.THRESH_BINARY)

            lip_color = np.zeros_like(frame, dtype=np.uint8)
            lip_color[:] = color  # Lip color (red)
            lip_color_masked = cv2.bitwise_and(lip_color, lip_color, mask=binary_mask)
            frame = cv2.addWeighted(frame, 1.0, lip_color_masked, 0.5, 0)
        
        return frame, True
    except Exception as e:
        raise RuntimeError(f"Error during lip color application: {str(e)}")

def apply_eyeshadow(frame, color):  # Soft pink shade
    gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)
    faces = faceDetector(gray, 0)

    if len(faces) == 0:
        return frame

    overlay = frame.copy()
    alpha = 0.6 # Adjust opacity
    mask = np.zeros_like(frame, dtype=np.uint8)

    for face in faces:
        landmarks = landmarkDetector(gray, face)
        landmarks = face_utils.shape_to_np(landmarks)

        left_eyeshadow = [landmarks[i] for i in [36, 3.7, 38, 39, 40, 41]]
        right_eyeshadow = [landmarks[i] for i in [42, 43, 44, 45, 46, 47]]

        left_eyeshadow = [(x, y - 18) for (x, y) in left_eyeshadow]
        right_eyeshadow = [(x, y - 18) for (x, y) in right_eyeshadow]

        left_eyeshadow[0] = (left_eyeshadow[0][0] - 10, left_eyeshadow[0][1])
        left_eyeshadow[-1] = (left_eyeshadow[-1][0] + 30, left_eyeshadow[-1][1])

        right_eyeshadow[0] = (right_eyeshadow[0][0] - 10, right_eyeshadow[0][1])
        right_eyeshadow[-1] = (right_eyeshadow[-1][0] + 30, right_eyeshadow[-1][1])

        cv2.fillPoly(mask, [np.array(left_eyeshadow)], color)
        cv2.fillPoly(mask, [np.array(right_eyeshadow)], color)

    mask = cv2.GaussianBlur(mask, (25, 25), 20)
    frame = cv2.addWeighted(frame, 1, mask, alpha, 0)  # Reduced opacity

    # cv2.addWeighted(mask, alpha, frame, 1 - alpha, 0,frame)
    # frame = cv2.convertScaleAbs(frame, alpha=1.1, beta=15)  # Adjust brightness and contrast

    return frame,True

def apply_kajal(frame,color):
    try:
        gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)
        faces = faceDetector(gray, 0)

        if len(faces) == 0:
            return frame, False  # Return original frame if no faces are detected

        for face in faces:
            face_landmarks = landmarkDetector(gray, face)
            face_landmarks = face_utils.shape_to_np(face_landmarks)

            # Define specific points for the lower eyeline
            left_eye_lower = face_landmarks[[39 , 40, 41, 36 ]]
            right_eye_lower = face_landmarks[[ 45 ,46, 47, 42]]

            # Draw kajal for the left lower eyeline
            cv2.polylines(frame, [np.array(left_eye_lower)], isClosed=False, color=color, thickness=2)

            # Draw kajal for the right lower eyeline
            cv2.polylines(frame, [np.array(right_eye_lower)], isClosed=False, color=color, thickness=2)

        return frame, True
    except Exception as e:
        raise RuntimeError(f"Error during kajal application: {str(e)}")

def apply_eyeliner(frame,color):
    try:
        gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)
        faces = faceDetector(gray, 0)

        if len(faces) == 0:
            return frame, False  # Return original frame if no faces are detected

        for face in faces:
            face_landmarks = landmarkDetector(gray, face)
            face_landmarks = face_utils.shape_to_np(face_landmarks)

            # Define specific points for eyeliner (adjusted points to go slightly below eyelids)
            left_eye_upper = face_landmarks[36:40]  # Points 37, 38, 39, 40
            right_eye_upper = face_landmarks[42:46]  # Points 43, 44, 45, 46

            # Shift the points slightly downward to position eyeliner just below the eyelids
            shift_y = -1  # Adjust this value for a slight downward shift
            left_eye_upper = [(x, y + shift_y) for (x, y) in left_eye_upper]
            right_eye_upper = [(x, y + shift_y) for (x, y) in right_eye_upper]

            # Draw thick eyeliner for left eye
            cv2.polylines(frame, [np.array(left_eye_upper)], isClosed=False, color=color, thickness=2)

            # Draw thick eyeliner for right eye
            cv2.polylines(frame, [np.array(right_eye_upper)], isClosed=False, color=color, thickness=2)

        return frame, True
    except Exception as e:
        raise RuntimeError(f"Error during eyeliner application: {str(e)}")

def process_image(effect,color):
    try:
        if 'file' not in request.files:
            return jsonify({'error': 'No file part'}), 400
        file = request.files['file']
        if file.filename == '':
            return jsonify({'error': 'No selected file'}), 400

        input_image_path = os.path.join(IMG_FOLDER, "input_image.jpg")
        file.save(input_image_path)

        image = Image.open(input_image_path).convert('RGB')
        image_np = np.array(image)
        color_tuple = tuple(map(int, color.split(",")))
        if effect == 'Lipstick':
            output_image_np, face_detected = apply_lip_color(image_np,color_tuple)
        elif effect == 'Eyeshadow':
            output_image_np, face_detected = apply_eyeshadow(image_np,color_tuple)
        elif effect == 'Kajal':
            output_image_np, face_detected = apply_kajal(image_np,color_tuple)
        elif effect == 'Eyeliner':
            output_image_np, face_detected = apply_eyeliner(image_np,color_tuple)
        elif effect == 'Blush':
            output_image_np, face_detected = apply_blush(image_np,color_tuple)
        elif effect == 'HairColor':
            output_image_np, face_detected = apply_hair_color(image_np,color_tuple)
       
        else:
            return jsonify({'error': 'Invalid effect'}), 400

        if not face_detected:
            return jsonify({'error': 'No faces detected in the image'}), 400

        output_image_pil = Image.fromarray(output_image_np)
        output_image_path = os.path.join(IMG_FOLDER, 'output_image.jpg')
        output_image_pil.save(output_image_path)

        return send_file(output_image_path, mimetype='image/jpeg')

    except Exception as e:
        return jsonify({'error': str(e)}), 500

@app.route('/upload/<effect>/<color>', methods=['POST'])
def upload_file(effect,color):
    return process_image(effect,color)

if __name__ == "__main__":
    app.run(debug=True)
