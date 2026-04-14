package school.lab_04.logic;

import school.lab_04.model.FuzzyValue;

public class Fuzzifier {
    public static FuzzyValue fuzzyTemperature(double t) {
        double low = Formulas.calculateLow(t, 0, 20);
        double mid = Formulas.calculateMid(t, 10, 20, 30);
        double high = Formulas.calculateHigh(t, 20, 40);
        return new FuzzyValue(low, mid, high);
    }

    public static FuzzyValue fuzzyHumidity(double h) {
        double low = Formulas.calculateLow(h, 0, 60);
        double mid = Formulas.calculateMid(h, 30, 60, 90);
        double high = Formulas.calculateHigh(h, 60, 100);
        return new FuzzyValue(low, mid, high);
    }

    public static FuzzyValue fuzzyPressure(double p) {
        double low = Formulas.calculateLow(p, 960, 1000);
        double mid = Formulas.calculateMid(p, 980, 1000, 1020);
        double high = Formulas.calculateHigh(p, 1000, 1040);
        return new FuzzyValue(low, mid, high);
    }
}
