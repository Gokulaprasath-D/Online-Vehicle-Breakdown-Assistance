from flask import Flask, render_template, request, jsonify

app = Flask(__name__)

solutions = {
    'hi':"Hi there, What's your problem?",
    'who are you':"I'm your personal chatbot created by Metro Mechanics.",
    'who created you':"I was created by Metro Mechanics.",
    'tire puncture': "It seems like you have a flat tire. Make sure your car is parked safely. If you have a spare tire and tools, you can replace it. If not, You are recommend contacting our Metro Mechanicss",
    'flat tire': "It seems like you have a flat tire. Make sure your car is parked safely. If you have a spare tire and tools, you can replace it. If not, You are recommend contacting our Metro Mechanicss",
    'engine': "If your engine isn't starting, you can check your battery connections and fuel level. If everything seems fine, it might be an electrical or mechanical issue, and you should call our mechanical services for further inspection.",
    'battery': "If your car's battery is dead, you can jump-start it using jumper cables if available. If you're not able to jump-start it, you can call our roadside assistance or replace the battery if it's old.",
    'overheating': "If your vehicle is overheating, pull over to a safe place immediately and turn off the engine. Wait for the engine to cool before opening the hood. Check if there is enough coolant in the radiator. If this happens often, contact our mechanic.",
    'tow': "For towing assistance, contact your insurance provider or a local towing service. Make sure to park your vehicle in a safe location while waiting for the tow truck.",
    'ignition': "If your car won’t start and you’ve ruled out the battery, it could be an issue with the ignition system. Check if the key turns fully in the ignition or if you hear a clicking sound. If it's an ignition switch issue, you may need a professional mechanic to replace it. For now, try removing the key, turning the steering wheel, and reinserting the key.",
    'brakes': "If you're experiencing brake issues, such as squealing or difficulty pressing the pedal, your brake pads may be worn or there may be an issue with the brake fluid. If the brakes feel spongy or unresponsive, do not drive the vehicle further. Contact a mechanic immediately for brake inspection or assistance.",
    'transmission': "Transmission issues can manifest as difficulty in shifting gears or grinding sounds when changing gears. If you notice these signs, avoid driving further as it could cause more damage. Get your transmission fluid checked, and contact a mechanic for a full inspection.",
    'overheating_hot_day': "If your car overheats on a hot day, it could be due to a failing cooling system or insufficient coolant. Turn off the air conditioner, pull over to a safe spot, and allow the engine to cool down. After the engine cools, check the coolant level and refill if necessary. If overheating continues, you may have a radiator or thermostat issue that requires professional attention.",
    'strange_noises': "Strange noises from your vehicle, such as grinding, clunking, or squealing, can indicate various issues. For example, grinding while braking could mean worn brake pads, and clunking while driving might indicate suspension problems. If you notice unusual sounds, it’s best to stop driving and get your car checked by a mechanic.",
    'fuel system': "If your car is struggling to start or has poor acceleration, it could be a fuel system issue. Check if you're running low on fuel or if the fuel filter is clogged. A mechanic can help inspect and clean the fuel injectors or replace the fuel filter if needed.",
    'stalling': "If your car stalls while driving, it could be an issue with the fuel pump, ignition system, or a dirty air filter. Try restarting the car, but if it stalls frequently, it’s important to get the vehicle inspected as soon as possible. Continuing to drive may worsen the issue.",
    'alternator': "If your headlights are dimming or the dashboard lights are flickering, it might be an alternator issue. The alternator charges your car's battery while driving. If it fails, the battery will eventually die. To confirm, check the battery warning light on your dashboard. It’s advisable to have your alternator checked by a professional immediately.",
    'low oil': "If you see the oil pressure warning light, pull over immediately and check the oil level. Driving with low oil pressure can severely damage your engine. If the oil level is low, add oil, but if the warning light stays on, it’s best to get your car towed to a mechanic to avoid engine damage.",
    'steering': "If your steering wheel is difficult to turn or feels jerky, there may be an issue with the power steering system or the steering fluid. Check the power steering fluid level and refill if low. If the problem persists, contact a mechanic for further inspection.",
    'vibration': "If your car vibrates while driving, it may indicate misaligned tires, worn suspension, or engine issues. Check your tires for uneven wear or under-inflation. If the problem continues, have a mechanic inspect your vehicle's suspension and alignment.",
    'exhaust': "If you notice thick smoke coming from your exhaust or hear loud noises, you may have an exhaust system issue. This could be a leak or a failing catalytic converter. It’s important to have your exhaust system inspected as soon as possible, as issues can lead to decreased fuel efficiency and increased emissions.",
    'electrical_system': "If multiple electrical components, like lights or dashboard instruments, are failing, it could be an issue with your car's electrical system. This might be a blown fuse, faulty wiring, or alternator problems. It’s best to have a professional diagnose the issue.",
    'air_conditioning': "If your air conditioning stops working or isn’t cooling effectively, it could be due to a refrigerant leak, a failing compressor, or a clogged condenser. Check if the air filter needs replacing, but if that doesn’t resolve the issue, you may need to visit a mechanic for further diagnosis.",
    'wipers': "If your windshield wipers are not functioning properly, check if the blades are worn out or if there’s a problem with the wiper motor or fuse. If the blades are fine, you may need to replace a blown fuse or repair the motor. This is important for safe driving, especially in bad weather.",
    'thank you':"You are welcome, Drive Safely.",
    'check_engine_light': "If the check engine light comes on, it could be for several reasons, such as a loose gas cap, a faulty oxygen sensor, or an engine misfire. If the light is steady, you can continue driving but should get your car checked soon. If the light is flashing, it’s a serious issue, and you should stop driving and contact a mechanic immediately."
}

def get_solution(user_input):
    user_input = user_input.lower()
    for problem, solution in solutions.items():
        if problem in user_input:
            return solution
    return "I'm not quite sure what the problem is. Can you describe it in more detail, or you may need to contact a professional for further assistance."

@app.route('/')
def index():
    return render_template('index.html')

@app.route('/ask', methods=['POST'])
def ask():
    user_input = request.form['user_input']
    response = get_solution(user_input)
    return jsonify({'response': response})

if __name__ == '__main__':
    app.run(debug=True)
