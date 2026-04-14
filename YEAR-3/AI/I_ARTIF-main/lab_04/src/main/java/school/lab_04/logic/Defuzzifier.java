package school.lab_04.logic;

public class Defuzzifier {

    private static final double C_LOW = 20;
    private static final double C_MEDIUM = 50;
    private static final double C_HIGH = 80;

    public static double defuzzify(double rainLow, double rainMedium, double rainHigh) {

        double numerator = rainLow * C_LOW +
                rainMedium * C_MEDIUM +
                rainHigh * C_HIGH;

        double denominator = rainLow + rainMedium + rainHigh;

        if (denominator == 0) return 0;

        return numerator / denominator;
    }
}
