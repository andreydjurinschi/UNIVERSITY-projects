package school.lab_04.service;

import school.lab_04.logic.Fuzzifier;
import school.lab_04.logic.FuzzyRuleEngine;
import school.lab_04.model.FuzzyValue;


public class FuzzyService {

    public double predictRain(double temperature,
                              double humidity,
                              double pressure) {

        FuzzyValue tempF = Fuzzifier.fuzzyTemperature(temperature);
        FuzzyValue humF = Fuzzifier.fuzzyHumidity(humidity);
        FuzzyValue presF = Fuzzifier.fuzzyPressure(pressure);

        System.out.println("Temp Fuzzy: " + tempF);
        System.out.println("Hum  Fuzzy: " + humF);
        System.out.println("Pres Fuzzy: " + presF);

        FuzzyValue rainSet = FuzzyRuleEngine.applyRules(tempF, humF, presF);

        double rainPercent = FuzzyRuleEngine.defuzzify(rainSet);

        return Math.round(rainPercent * 100.0) / 100.0;
    }
}

