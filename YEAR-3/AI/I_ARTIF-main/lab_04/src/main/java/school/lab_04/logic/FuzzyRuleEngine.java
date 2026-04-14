package school.lab_04.logic;

import school.lab_04.model.*;

public class FuzzyRuleEngine {

    public static FuzzyValue applyRules(
            FuzzyValue temp, FuzzyValue hum, FuzzyValue pres) {

        double rainLow = 0;
        double rainMed = 0;
        double rainHigh = 0;

        // R1: Humidity High → Rain High
        rainHigh = Math.max(rainHigh, hum.getHigh());

        // R2: Hum Mid ∧ Pres Low → Rain High
        rainHigh = Math.max(rainHigh,
                Math.min(hum.getMid(), pres.getLow()));

        // R3: Hum Mid ∧ Pres Medium → Rain Medium
        rainMed = Math.max(rainMed,
                Math.min(hum.getMid(), pres.getMid()));

        // R4: Pressure High → Rain Low
        rainLow = Math.max(rainLow, pres.getHigh());

        // R5: Humidity Low → Rain Low
        rainLow = Math.max(rainLow, hum.getLow());

        // R6: Temp High ∧ Hum High → Rain High
        rainHigh = Math.max(rainHigh,
                Math.min(temp.getHigh(), hum.getHigh()));

        return new FuzzyValue(rainLow, rainMed, rainHigh);
    }

    public static double defuzzify(FuzzyValue rain) {
        double num =
                rain.getLow() * RainProbability.LOW.getCenter() +
                        rain.getMid() * RainProbability.MEDIUM.getCenter() +
                        rain.getHigh() * RainProbability.HIGH.getCenter();

        double den = rain.getLow() + rain.getMid() + rain.getHigh();
        if (den == 0) return 0.0;

        return num / den;
    }
}
