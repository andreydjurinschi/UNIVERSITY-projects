package school.lab_04.model;

public class FuzzyValue {
    private double low;
    private double medium;
    private double high;

    public FuzzyValue(double low, double medium, double high) {
        this.low = low;
        this.medium = medium;
        this.high = high;
    }

    public double getLow() { return low; }
    public double getMid() { return medium; }
    public double getHigh() { return high; }

    @Override
    public String toString() {
        return "low=" + low + " mid=" + medium + " high=" + high;
    }
}

